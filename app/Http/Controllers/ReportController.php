<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\ApplicationFeePayment;
use App\Models\Payment;
use App\Models\PaymentAccount;
use App\Models\PaymentSchedule;
use App\Models\Plot;
use App\Models\PlotArea;
use App\Models\User;
use Carbon\Carbon;
use DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function paymentDue(){
        if (!isStaff()){ return redirect('user_dashboard'); }
        $areas = PlotArea::where(['status'=>'active'])->get();
        $customers = User::where(['user_type'=>'customer', 'status'=>'active'])->get();
        return view('system.pages.reports.payment_due', compact('areas','customers'));
    }

    public function allTimePaymentDue(Request $r)
    {
        $data = $r->validate([
            //'start_date' => ['nullable','date'],
            //'end_date'   => ['nullable','date'],
            //'status'     => ['nullable','in:pending,partial,paid'],
            //'user_id'    => ['nullable','integer'],
            //'plot_id'    => ['nullable','integer'],
            //'booking_id' => ['nullable','integer'],
            'plot_area'    => ['nullable','integer','exists:plot_areas,id'],
        ]);

        $start = now()->startOfYear()->toDateString();
        $end = now()->endOfYear()->toDateString();

        $q = PaymentSchedule::with([
            'booking.bookingUser',
            'booking.bookingPlot.plotArea',
        ])
            ->whereBetween('due_date', [$start, $end])
            ->when($r->plot_area ?: null, function ($x, $areaId) {
                $x->whereHas('booking.bookingPlot', fn($y) => $y->where('area_id', $areaId));
            });

        $totals = (clone $q)->selectRaw('
        COALESCE(SUM(amount),0) as total_amount,
        COALESCE(SUM(amount_paid),0) as total_paid,
        COALESCE(SUM(amount - amount_paid),0) as total_balance')->first();

        $rows = $q->orderBy('due_date')->orderBy('period_number')
            ->paginate(100)->withQueryString();

        // For the filter dropdown
        $areas = PlotArea::orderBy('name')->get(['id','name']);

        return view('system.pages.reports.load_payment_due', [
            'rows'   => $rows,
            'start'  => $start,
            'end'    => $end,
            'totals' => $totals,
            'areas'  => $areas,
        ]);
    }

    public function filterPaymentDue(Request $r){
        $data = $r->validate([
            'start_date' => ['nullable','date'],
            'end_date'   => ['nullable','date'],
            'status'     => ['nullable','in:pending,partial,paid'],
            'user_id'    => ['nullable','integer'],
            'plot_id'    => ['nullable','integer'],
            'booking_id' => ['nullable','integer'],
            'plot_area'    => ['nullable','integer','exists:plot_areas,id'],
        ]);

        $start = $data['start_date'] ?: now()->startOfYear()->toDateString();
        $end   = $data['end_date']   ?: now()->endOfYear()->toDateString();
        if ($start > $end) { [$start, $end] = [$end, $start]; }

        $q = PaymentSchedule::with([
            'booking.bookingUser',
            'booking.bookingPlot.plotArea',
        ])
            ->whereBetween('due_date', [$start, $end])
//            ->when(($data['status'] ?: null) === null,
//                fn($x) => $x->whereIn('status',['pending','partial','paid'])
//            )
//            ->when(($data['status'] ?: null) !== null,
//                fn($x) => $x->where('status', $data['status'])
//            )
//            ->when($data['plot_id'] ?: null,
//                fn($x,$v) => $x->where('plot_id',$v)
//            )
//            ->when($data['booking_id'] ?: null,
//                fn($x,$v) => $x->where('booking_id',$v)
//            )
            ->when($data['user_id'] ?: null,
                fn($x,$v) => $x->where('user_id',$v)
            )
            ->when($r->plot_area ?: null, function ($x, $areaId) {
                $x->whereHas('booking.bookingPlot', fn($y) => $y->where('area_id', $areaId));
            });

        $totals = (clone $q)->selectRaw('
        COALESCE(SUM(amount),0) as total_amount,
        COALESCE(SUM(amount_paid),0) as total_paid,
        COALESCE(SUM(amount - amount_paid),0) as total_balance')->first();

        $rows = $q->orderBy('due_date')->orderBy('period_number')
            ->paginate(100)->withQueryString();

        // For the filter dropdown
        $areas = PlotArea::orderBy('name')->get(['id','name']);

        return view('system.pages.reports.load_payment_due', [
            'rows'   => $rows,
            'start'  => $start,
            'end'    => $end,
            'totals' => $totals,
            'filters'=> $data,
            'areas'  => $areas,
        ]);
    }

    public function paymentDueExport(Request $r): StreamedResponse
    {
        $start = $r->get('start_date', now()->startOfYear()->toDateString());
        $end   = $r->get('end_date',   now()->endOfYear()->toDateString());
        if ($start > $end) { [$start, $end] = [$end, $start]; }

        $areaId = $r->integer('plot_area');
        $userId = $r->integer('user_id');

        $q = PaymentSchedule::with(['booking.bookingUser','booking.bookingPlot.plotArea'])
            ->whereBetween('due_date', [$start, $end])
            ->whereIn('status', ['pending','partial','paid'])
            ->when($userId ?: null,
                fn($x,$v) => $x->where('user_id',$v)
            )
            ->when($areaId, fn($x) =>
            $x->whereHas('booking.bookingPlot', fn($y) => $y->where('area_id', $areaId))
            )
            ->orderBy('due_date')->orderBy('period_number');

        $rows = $q->get();

        $filename = "payment-due-{$start}_to_{$end}.csv";
        $headers  = [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function () use ($rows) {
            $out = fopen('php://output', 'wb');
            fputcsv($out, ['Booking Ref','Customer','Plot','Installment','Start Date','Due Date','Amount','Paid','Balance','Status','Aging']);
            foreach ($rows as $row) {
                $balance = round($row->amount - $row->amount_paid, 2);
                $days = now()->startOfDay()->diffInDays($row->due_date, false);
                $aging = $days < 0 ? ("Overdue ".abs($days)."d") : ($days === 0 ? "Due Today" : "Due in {$days}d");
                fputcsv($out, [
                    $row->booking->bk_reference ?? '',
                    optional($row->booking->bookingUser)->fname.' '.optional($row->booking->bookingUser)->lname ?? '',
                    optional($row->booking->bookingPlot)->plot_code ?? '',
                    $row->period_number,
                    $row->start_date->toDateString(),
                    $row->due_date->toDateString(),
                    number_format($row->amount, 2),
                    number_format($row->amount_paid, 2),
                    number_format($balance, 2),
                    $row->status,
                    $aging,
                ]);
            }
            fclose($out);
        };

        return Response::stream($callback, 200, $headers);
    }

    public function sales()
    {
        if (!isStaff()){ return redirect('user_dashboard'); }
        $areas = PlotArea::where(['status'=>'active'])->get();
        $customers = User::where(['user_type'=>'customer', 'status'=>'active'])->get();
        $accounts = PaymentAccount::all();
        return view('system.pages.reports.sales', compact('areas','customers','accounts'));
    }

    public function allTimeSales(Request $r)
    {
        // Filters
        $data = $r->validate([
            //'start_date' => ['nullable','date'],
            //'end_date'   => ['nullable','date'],
            'area_id'    => ['nullable','integer','exists:plot_areas,id'],
            'user_id'    => ['nullable','integer','exists:users,id'],
            //'plot_id'    => ['nullable','integer','exists:plots,id'],
            'pay_account'     => ['nullable','integer','exists:payment_accounts,id'],
        ]);

        $start = now()->startOfMonth()->toDateString();
        $end   = now()->endOfMonth()->toDateString();
        if ($start > $end) { [$start, $end] = [$end, $start]; }

        // Base query: cash collected in paid_at range
        $q = Payment::with(['booking.bookingUser','booking.bookingPlot.plotArea'])
            ->whereBetween('paid_at', [$start, $end])
            ->when($data['user_id']  ?? null, fn($x,$v)=>$x->where('user_id',$v))
            //->when($data['plot_id']  ?? null, fn($x,$v)=>$x->where('plot_id',$v))
            ->when($data['pay_account']   ?? null, fn($x,$v)=>$x->where('pay_account',$v))
            ->when($data['area_id']  ?? null, function ($x, $areaId) {
                $x->whereHas('booking.bookingPlot', fn($y)=>$y->where('area_id',$areaId));
            });

        // Totals
        $totals = (clone $q)->selectRaw('COUNT(*) as count_payments, COALESCE(SUM(amount),0) as total_amount')->first();

        // Per-day breakdown (for a side summary card)
        $perDay = (clone $q)->selectRaw("DATE(paid_at) as d, SUM(amount) as total")
            ->groupBy('d')->orderBy('d')->get();

        // Per payment account (merchant + account number), including CASH if no pay_account
        $perAccount = (clone $q)
            ->leftJoin('payment_accounts as pa', 'pa.id', '=', 'payments.pay_account')
            ->select(
                DB::raw("
                        CASE
                          WHEN payments.pay_account IS NULL THEN 'CASH'
                          ELSE COALESCE(pa.merchant_name, '(unspecified)')
                        END as merchant
                    "),
                DB::raw("
                        CASE
                          WHEN payments.pay_account IS NULL THEN '(CASH)'
                          ELSE COALESCE(pa.account_number, '(CASH)')
                        END as account_number
                    "),
                DB::raw('SUM(payments.amount) as total')
            )
            ->groupBy('payments.pay_account','pa.id', 'pa.merchant_name', 'pa.account_number')
            ->orderBy('merchant')
            ->get();

        // Page table
        $rows = $q->orderBy('paid_at','desc')->paginate(100)->withQueryString();

        return view('system.pages.reports.load_sales', compact('rows','totals','perDay','start','end','perAccount'))
            ->with('filters',$data);
    }

    public function filterSales(Request $r)
    {
        // Filters
        $data = $r->validate([
            'start_date' => ['nullable','date'],
            'end_date'   => ['nullable','date'],
            'area_id'    => ['nullable','integer','exists:plot_areas,id'],
            'user_id'    => ['nullable','integer','exists:users,id'],
            //'plot_id'    => ['nullable','integer','exists:plots,id'],
            'pay_account'     => ['nullable','integer','exists:payment_accounts,id'],
        ]);

        $start = $data['start_date'] ?? now()->startOfMonth()->toDateString();
        $end   = $data['end_date']   ?? now()->endOfMonth()->toDateString();
        if ($start > $end) { [$start, $end] = [$end, $start]; }

        // Base query: cash collected in paid_at range
        $q = Payment::with(['booking.bookingUser','booking.bookingPlot.plotArea','payAccount'])
            ->whereBetween('paid_at', [$start, $end])
            ->when($data['user_id']  ?? null, fn($x,$v)=>$x->where('user_id',$v))
            ->when($data['plot_id']  ?? null, fn($x,$v)=>$x->where('plot_id',$v))
            ->when($data['pay_account']   ?? null, fn($x,$v)=>$x->where('pay_account',$v))
            ->when($data['area_id']  ?? null, function ($x, $areaId) {
                $x->whereHas('booking.bookingPlot', fn($y)=>$y->where('area_id',$areaId));
            });

        // Totals
        $totals = (clone $q)->selectRaw('COUNT(*) as count_payments, COALESCE(SUM(amount),0) as total_amount')->first();

        // Per-day breakdown (for a side summary card)
        $perDay = (clone $q)->selectRaw("DATE(paid_at) as d, SUM(amount) as total")
            ->groupBy('d')->orderBy('d')->get();

        // Per payment account (merchant + account number), including CASH if no pay_account
        $perAccount = (clone $q)
            ->leftJoin('payment_accounts as pa', 'pa.id', '=', 'payments.pay_account')
            ->select(
                DB::raw("
                        CASE
                          WHEN payments.pay_account IS NULL THEN 'CASH'
                          ELSE COALESCE(pa.merchant_name, '(unspecified)')
                        END as merchant
                    "),
                DB::raw("
                        CASE
                          WHEN payments.pay_account IS NULL THEN '(CASH)'
                          ELSE COALESCE(pa.account_number, '(CASH)')
                        END as account_number
                    "),
                DB::raw('SUM(payments.amount) as total')
            )
            ->groupBy('payments.pay_account','pa.id', 'pa.merchant_name', 'pa.account_number')
            ->orderBy('merchant')
            ->get();

        // Page table
        $rows = $q->orderBy('paid_at','desc')->paginate(100)->withQueryString();

        // For Area dropdown
        $areas = PlotArea::orderBy('name')->get(['id','name']);

        //For Customer dropdown
        $customers = User::where(['user_type'=>'customer'])->get();

        return view('system.pages.reports.load_sales', compact('rows','totals','perDay','perAccount','areas','start','end','customers'))
            ->with('filters',$data);
    }

    public function revenue()
    {
        if (!isStaff()){ return redirect('user_dashboard'); }
        $areas = PlotArea::where(['status'=>'active'])->get();
        $customers = User::where(['user_type'=>'customer', 'status'=>'active'])->get();
        return view('system.pages.reports.revenue', compact('areas','customers'));
    }

    public function allTimeRevenue(Request $r)
    {
        $data = $r->validate([
            //'start_date' => ['nullable','date'],
            //'end_date'   => ['nullable','date'],
            //'status'     => ['nullable','in:pending,partial,paid'],
            //'user_id'    => ['nullable','integer'],
            //'plot_id'    => ['nullable','integer'],
            //'booking_id' => ['nullable','integer'],
            'plot_area'    => ['nullable','integer','exists:plot_areas,id'],
        ]);

        $firstSchedule = PaymentSchedule::oldest('created_at')->first();
        $lastSchedule  = PaymentSchedule::latest('created_at')->first();

        if ($firstSchedule && $lastSchedule) {
            $start = $firstSchedule->created_at->copy()->startOfDay();
            $end   = $lastSchedule->created_at->copy()->endOfDay();
        }else{
            //$start = $end = null;
            $start = now()->startOfYear();
            $end = now()->endOfYear();
        }

        $q = PaymentSchedule::with([
            'booking.bookingUser',
            'booking.bookingPlot.plotArea',
        ])
            ->whereBetween('created_at', [$start, $end])
            ->when($r->plot_area ?: null, function ($x, $areaId) {
                $x->whereHas('booking.bookingPlot', fn($y) => $y->where('area_id', $areaId));
            });

        $totals = (clone $q)->selectRaw('
        COALESCE(SUM(amount),0) as total_amount,
        COALESCE(SUM(amount_paid),0) as total_paid,
        COALESCE(SUM(amount - amount_paid),0) as total_balance')->first();

        $rows = $q->orderBy('due_date')->orderBy('period_number')
            ->paginate(100)->withQueryString();

        // For the filter dropdown
        $areas = PlotArea::orderBy('name')->get(['id','name']);

        return view('system.pages.reports.load_revenue', [
            'rows'   => $rows,
            'start'  => $start,
            'end'    => $end,
            'totals' => $totals,
            'areas'  => $areas,
        ]);
    }

    public function filterRevenue(Request $r){
        $data = $r->validate([
            'start_date' => ['nullable','date'],
            'end_date'   => ['nullable','date'],
            'status'     => ['nullable','in:pending,partial,paid'],
            'user_id'    => ['nullable','integer'],
            'plot_id'    => ['nullable','integer'],
            'booking_id' => ['nullable','integer'],
            'plot_area'    => ['nullable','integer','exists:plot_areas,id'],
        ]);

        $start = $data['start_date'] ?: now()->startOfMonth()->toDateString();
        $end   = $data['end_date']   ?: now()->endOfMonth()->toDateString();
        if ($start > $end) { [$start, $end] = [$end, $start]; }

        $q = PaymentSchedule::with([
            'booking.bookingUser',
            'booking.bookingPlot.plotArea',
        ])
            ->whereBetween('due_date', [$start, $end])
//            ->when(($data['status'] ?: null) === null,
//                fn($x) => $x->whereIn('status',['pending','partial'])
//            )
//            ->when(($data['status'] ?: null) !== null,
//                fn($x) => $x->where('status', $data['status'])
//            )
//            ->when($data['plot_id'] ?: null,
//                fn($x,$v) => $x->where('plot_id',$v)
//            )
//            ->when($data['booking_id'] ?: null,
//                fn($x,$v) => $x->where('booking_id',$v)
//            )
            ->when($data['user_id'] ?: null,
                fn($x,$v) => $x->where('user_id',$v)
            )
            ->when($r->plot_area ?: null, function ($x, $areaId) {
                $x->whereHas('booking.bookingPlot', fn($y) => $y->where('area_id', $areaId));
            });

        $totals = (clone $q)->selectRaw('
        COALESCE(SUM(amount),0) as total_amount,
        COALESCE(SUM(amount_paid),0) as total_paid,
        COALESCE(SUM(amount - amount_paid),0) as total_balance')->first();

        $rows = $q->orderBy('due_date')->orderBy('period_number')
            ->paginate(100)->withQueryString();

        // For the filter dropdown
        $areas = PlotArea::orderBy('name')->get(['id','name']);

        return view('system.pages.reports.load_revenue', [
            'rows'   => $rows,
            'start'  => $start,
            'end'    => $end,
            'totals' => $totals,
            'filters'=> $data,
            'areas'  => $areas,
        ]);
    }

    public function revenueExport(Request $r): StreamedResponse
    {
        // Reuse the same filter logic by calling paymentDue’s core pieces.
        // For brevity, re-run minimal filter here:
        $start = $r->get('start_date', now()->startOfMonth()->toDateString());
        $end   = $r->get('end_date',   now()->endOfMonth()->toDateString());
        if ($start > $end) { [$start, $end] = [$end, $start]; }

        $areaId = $r->integer('plot_area');
        $userId = $r->integer('user_id');

        $q = PaymentSchedule::with(['booking.bookingUser','booking.bookingPlot.plotArea'])
            ->whereBetween('due_date', [$start, $end])
            ->whereIn('status', ['pending','partial'])
            ->when($userId ?: null,
                fn($x,$v) => $x->where('user_id',$v)
            )
            ->when($areaId, fn($x) =>
            $x->whereHas('booking.bookingPlot', fn($y) => $y->where('area_id', $areaId))
            )
            ->orderBy('due_date')->orderBy('period_number');

        $rows = $q->get();

        $filename = "sales-revenue-{$start}_to_{$end}.csv";
        $headers  = [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function () use ($rows) {
            $out = fopen('php://output', 'wb');
            fputcsv($out, ['Booking Ref','Customer','Plot','Installment','Start Date','Due Date','Amount','Paid','Balance','Status','Aging']);
            foreach ($rows as $row) {
                $balance = round($row->amount - $row->amount_paid, 2);
                $days = now()->startOfDay()->diffInDays($row->due_date, false);
                $aging = $days < 0 ? ("Overdue ".abs($days)."d") : ($days === 0 ? "Due Today" : "Due in {$days}d");
                fputcsv($out, [
                    $row->booking->bk_reference ?? '',
                    optional($row->booking->bookingUser)->fname.' '.optional($row->booking->bookingUser)->lname ?? '',
                    optional($row->booking->bookingPlot)->plot_code ?? '',
                    $row->period_number,
                    $row->start_date->toDateString(),
                    $row->due_date->toDateString(),
                    number_format($row->amount, 2),
                    number_format($row->amount_paid, 2),
                    number_format($balance, 2),
                    $row->status,
                    $aging,
                ]);
            }
            fclose($out);
        };

        return Response::stream($callback, 200, $headers);
    }

    public function applicationFeeReport()
    {
        if (!isStaff()){ return redirect('user_dashboard'); }
        $areas = PlotArea::where(['status'=>'active'])->get();
        $customers = User::where(['user_type'=>'customer', 'status'=>'active'])->get();
        $accounts = PaymentAccount::all();
        return view('system.pages.reports.application_fee', compact('areas','customers','accounts'));
    }

    public function allTimeApplicationFee(Request $r)
    {
        // Filters
        $data = $r->validate([
            'area_id'     => ['nullable','integer','exists:plot_areas,id'],
            'user_id'     => ['nullable','integer','exists:users,id'],
            'pay_account' => ['nullable','integer','exists:payment_accounts,id'],
        ]);

        $start = now()->startOfMonth();
        $end   = now()->endOfMonth();
        if ($start > $end) { [$start, $end] = [$end, $start]; }

        // Base scope — IMPORTANT: qualify all columns from the payments table
        $q = ApplicationFeePayment::with(['booking','user','booking.bookingPlot.plotArea'])
            ->where('application_fee_payments.status', 'paid')
            ->whereBetween('application_fee_payments.updated_at', [$start, $end])
            ->when($data['user_id'] ?? null, fn($x,$v) => $x->where('application_fee_payments.user_id', $v))
            ->when($data['pay_account'] ?? null, fn($x,$v) => $x->where('application_fee_payments.pay_account', $v))
            ->when($data['area_id'] ?? null, function ($x, $areaId) {
                $x->whereHas('booking.bookingPlot', fn($y) => $y->where('area_id', $areaId));
            });

        // Totals
        $totals = (clone $q)
            ->selectRaw('COUNT(*) as count_payments, COALESCE(SUM(application_fee_payments.amount),0) as total_amount')
            ->first();

        // Per-day breakdown
        $perDay = (clone $q)
            ->selectRaw('DATE(application_fee_payments.updated_at) as d, SUM(application_fee_payments.amount) as total')
            ->groupBy('d')
            ->orderBy('d')
            ->get();

        // Per payment account (merchant + account number), including CASH if no pay_account
        $perAccount = (clone $q)
            ->leftJoin('payment_accounts as pa', 'pa.id', '=', 'application_fee_payments.pay_account')
            ->select(
                DB::raw("
                CASE
                  WHEN application_fee_payments.pay_account IS NULL THEN 'CASH'
                  ELSE COALESCE(pa.merchant_name, '(unspecified)')
                END as merchant
            "),
                DB::raw("
                CASE
                  WHEN application_fee_payments.pay_account IS NULL THEN '(CASH)'
                  ELSE COALESCE(pa.account_number, '(CASH)')
                END as account_number
            "),
                DB::raw('SUM(application_fee_payments.amount) as total')
            )
            ->groupBy(
                'application_fee_payments.pay_account',
                'pa.id',
                'pa.merchant_name',
                'pa.account_number'
            )
            ->orderBy('merchant')
            ->get();

        // Page table
        $rows = (clone $q)
            ->orderBy('application_fee_payments.updated_at', 'desc')
            ->paginate(100)
            ->withQueryString();

        return view('system.pages.reports.load_application_fee', compact('rows','totals','perDay','start','end','perAccount'))
            ->with('filters', $data);
    }

    public function filterApplicationFee(Request $r)
    {
        // Filters
        $data = $r->validate([
            'start_date' => ['nullable','date'],
            'end_date'   => ['nullable','date'],
            'area_id'    => ['nullable','integer','exists:plot_areas,id'],
            'user_id'    => ['nullable','integer','exists:users,id'],
            //'plot_id'    => ['nullable','integer','exists:plots,id'],
            'pay_account'     => ['nullable','integer','exists:payment_accounts,id'],
        ]);

        $start = Carbon::parse($data['start_date'])->startOfDay();
        $end   = Carbon::parse($data['end_date'])->endOfDay();
        if ($start > $end) { [$start, $end] = [$end, $start]; }

        // Base scope — IMPORTANT: qualify all columns from the payments table
        $q = ApplicationFeePayment::with(['booking','user','booking.bookingPlot.plotArea'])
            ->where('application_fee_payments.status', 'paid')
            ->whereBetween('application_fee_payments.updated_at', [$start, $end])
            ->when($data['user_id'] ?? null, fn($x,$v) => $x->where('application_fee_payments.user_id', $v))
            ->when($data['pay_account'] ?? null, fn($x,$v) => $x->where('application_fee_payments.pay_account', $v))
            ->when($data['area_id'] ?? null, function ($x, $areaId) {
                $x->whereHas('booking.bookingPlot', fn($y) => $y->where('area_id', $areaId));
            });

        // Totals
        $totals = (clone $q)
            ->selectRaw('COUNT(*) as count_payments, COALESCE(SUM(application_fee_payments.amount),0) as total_amount')
            ->first();

        // Per-day breakdown
        $perDay = (clone $q)
            ->selectRaw('DATE(application_fee_payments.updated_at) as d, SUM(application_fee_payments.amount) as total')
            ->groupBy('d')
            ->orderBy('d')
            ->get();

        // Per payment account (merchant + account number), including CASH if no pay_account
        $perAccount = (clone $q)
            ->leftJoin('payment_accounts as pa', 'pa.id', '=', 'application_fee_payments.pay_account')
            ->select(
                DB::raw("
                CASE
                  WHEN application_fee_payments.pay_account IS NULL THEN 'CASH'
                  ELSE COALESCE(pa.merchant_name, '(unspecified)')
                END as merchant
            "),
                DB::raw("
                CASE
                  WHEN application_fee_payments.pay_account IS NULL THEN '(CASH)'
                  ELSE COALESCE(pa.account_number, '(CASH)')
                END as account_number
            "),
                DB::raw('SUM(application_fee_payments.amount) as total')
            )
            ->groupBy(
                'application_fee_payments.pay_account',
                'pa.id',
                'pa.merchant_name',
                'pa.account_number'
            )
            ->orderBy('merchant')
            ->get();

        // Page table
        $rows = (clone $q)
            ->orderBy('application_fee_payments.updated_at', 'desc')
            ->paginate(100)
            ->withQueryString();

        return view('system.pages.reports.load_application_fee', compact('rows','totals','perDay','start','end','perAccount'))
            ->with('filters', $data);
    }

    public function activityReport()
    {
        $activityLogs = ActivityLog::latest()->get();
        return view('system.pages.reports.activity-log', compact('activityLogs'));
    }
}
