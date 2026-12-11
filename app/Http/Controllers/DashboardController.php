<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Company;
use App\Models\PaymentSchedule;
use App\Models\Plot;
use App\Models\PlotArea;
use App\Models\PlotCategory;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
class DashboardController extends Controller
{
    public function index()
    {
        if (!isStaff()){ return redirect('user_dashboard'); }
        $company = Company::first();
        $areas = PlotArea::all();
        $userCount = User::whereIn('status', ['active'])->where('user_type','customer')->count();
        return view('system.pages.dashboard.index',compact('company','userCount','areas'));
    }

    public function allTimeStats(Request $r)
    {
        $r->validate([
            'plot_area'    => ['nullable','integer','exists:plot_areas,id'],
        ]);

        $start = now()->startOfMonth()->toDateString();
        $end = now()->endOfMonth()->toDateString();

        $paymentDues = PaymentSchedule::with([
            'booking.bookingUser',
            'booking.bookingPlot.plotArea',
        ])
            ->whereBetween('due_date', [$start, $end])
            ->whereIn('status', ['pending', 'partial','paid'])
            ->when($r->plot_area ?: null, function ($x, $areaId) {
                $x->whereHas('booking.bookingPlot', fn($y) => $y->where('area_id', $areaId));
            });

        $totalDues = (clone $paymentDues)->selectRaw('
        COALESCE(SUM(amount),0) as total_amount,
        COALESCE(SUM(amount_paid),0) as total_paid,
        COALESCE(SUM(amount - amount_paid),0) as total_balance')->first();

        if (!empty($r->plot_area)){
            $totalPlots = Plot::where('area_id', $r->plot_area)->count();
            $availablePlots = Plot::where('area_id', $r->plot_area)->whereIn('status',['available'])->count();
            $reservedPlots = Plot::where('area_id', $r->plot_area)->whereIn('status',['reserved'])->count();
            $onAgreement = Plot::where('area_id', $r->plot_area)->whereIn('status',['agreement'])->count();
            $bookedPlots = Plot::whereHas('booking', static function ($query) use($start, $end){
                $query->whereIn('status', ['approved']);
                $query->whereBetween('created_at', [$start, $end]);
            })->where('area_id', $r->plot_area)->count();
        }
        else{
            $totalPlots = Plot::all()->count();
            $availablePlots = Plot::whereIn('status',['available'])->count();
            $reservedPlots = Plot::whereIn('status',['reserved'])->count();
            $onAgreement = Plot::whereIn('status',['agreement'])->count();
            $bookedPlots = Plot::whereHas('booking', static function ($query) use($start, $end){
                $query->whereIn('status', ['approved']);
                $query->whereBetween('created_at', [$start, $end]);
            })->count();
        }

        $customers = User::where(['user_type'=>'customer','status'=>'active'])->count();

        $categories = PlotCategory::with('plot.booking')->get();

        return view('system.pages.dashboard.stats', compact('totalDues','totalPlots', 'availablePlots','bookedPlots','customers','reservedPlots','onAgreement','categories'));
    }

    public function filterStats(Request $r)
    {
        $data = $r->validate([
            'plot_area'    => ['nullable','integer','exists:plot_areas,id'],
            'start_date'    => ['required','date'],
            'end_date'    => ['required','date'],
        ]);

        $start = $data['start_date'] ?: now()->startOfMonth()->toDateString();
        $end   = $data['end_date']   ?: now()->endOfMonth()->toDateString();
        if ($start > $end) { [$start, $end] = [$end, $start]; }

        $paymentDues = PaymentSchedule::with([
            'booking.bookingUser',
            'booking.bookingPlot.plotArea',
        ])
            ->whereBetween('due_date', [$start, $end])
            ->whereIn('status', ['pending', 'partial','paid'])
            ->when($r->plot_area ?: null, function ($x, $areaId) {
                $x->whereHas('booking.bookingPlot', fn($y) => $y->where('area_id', $areaId));
            });

        $totalDues = (clone $paymentDues)->selectRaw('
        COALESCE(SUM(amount),0) as total_amount,
        COALESCE(SUM(amount_paid),0) as total_paid,
        COALESCE(SUM(amount - amount_paid),0) as total_balance')->first();

        if (!empty($r->plot_area)){
            $totalPlots = Plot::where('area_id', $r->plot_area)->count();
            $availablePlots = Plot::where('area_id', $r->plot_area)->whereIn('status',['available'])->count();
            $reservedPlots = Plot::where('area_id', $r->plot_area)->whereIn('status',['reserved'])->count();
            $onAgreement = Plot::where('area_id', $r->plot_area)->whereIn('status',['agreement'])->count();
            $bookedPlots = Plot::whereHas('booking', static function ($query) use($start, $end){
                $query->whereIn('status', ['approved']);
                $query->whereBetween('created_at', [$start, $end]);
            })->where('area_id', $r->plot_area)->count();
        }
        else{
            $totalPlots = Plot::all()->count();
            $availablePlots = Plot::whereIn('status',['available'])->count();
            $reservedPlots = Plot::whereIn('status',['reserved'])->count();
            $onAgreement = Plot::whereIn('status',['agreement'])->count();
            $bookedPlots = Plot::whereHas('booking', static function ($query) use($start, $end){
                $query->whereIn('status', ['approved']);
                $query->whereBetween('created_at', [$start, $end]);
            })->count();
        }

        $customers = User::where(['user_type'=>'customer','status'=>'active'])->count();

        $categories = PlotCategory::with('plot.booking')->get();

        return view('system.pages.dashboard.stats', compact('totalDues','totalPlots', 'availablePlots','bookedPlots','customers','reservedPlots','onAgreement','categories'));
    }

    public function salesChart(Request $r)
    {
        $data = $r->validate([
            'plot_area'    => ['nullable','integer','exists:plot_areas,id'],
            'start_date'    => ['required','date'],
            'end_date'    => ['required','date'],
        ]);

        $start = $data['start_date'] ?: now()->startOfMonth()->toDateString();
        $end   = $data['end_date']   ?: now()->endOfMonth()->toDateString();
        if ($start > $end) { [$start, $end] = [$end, $start]; }


        $from = Carbon::parse($start);
        $to = Carbon::parse($end);
        $diffDays = $from->diffInDays($to);
        if ($diffDays <= 6) {
            $interval = 'daily';
        } elseif ($diffDays <= 35) {
            $interval = 'weekly';
        } elseif ($diffDays <= 180) {
            $interval = 'monthly';
        } else {
            $interval = 'yearly';
        }

        // Build last 5 intervals ending at $to
        $intervals = [];

        for ($i = 0; $i < 5; $i++) {
            switch ($interval) {
                case 'daily':
                    $day = $from->copy()->subDays(4 - $i);
                    $intervals[] = [
                        'label' => $day->format('D d'),
                        'from' => $day->copy()->startOfDay(),
                        'to' => $day->copy()->endOfDay(),
                    ];
                    break;

                case 'weekly':
                    $weekStart = $to->copy()->startOfWeek()->subWeeks(4 - $i);
                    $intervals[] = [
                        'label' => 'Week ' . $weekStart->format('W'),
                        'from' => $weekStart,
                        'to' => $weekStart->copy()->endOfWeek(),
                    ];
                    break;

                case 'monthly':
                    $monthStart = $to->copy()->startOfMonth()->subMonths(4 - $i);
                    $intervals[] = [
                        'label' => $monthStart->format('M Y'),
                        'from' => $monthStart,
                        'to' => $monthStart->copy()->endOfMonth(),
                    ];
                    break;

                case 'yearly':
                    $yearStart = $to->copy()->startOfYear()->subYears(4 - $i);
                    $intervals[] = [
                        'label' => $yearStart->format('Y'),
                        'from' => $yearStart,
                        'to' => $yearStart->copy()->endOfYear(),
                    ];
                    break;
            }
        }

        // Prepare chart data
        $labels = [];
        $soldPlots = [];
        $revenue = [];
        $collections = [];

        foreach ($intervals as $int) {
            $labels[] = $int['label'];
            $soldPlots[] = soldOut($int['from'], $int['to'], $data['plot_area'] ?? null);
            $revenue[] = getRevenue($int['from'], $int['to'], $data['plot_area'] ?? null);
            $collections[] = getCollections($int['from'], $int['to'], $data['plot_area'] ?? null);
        }

        return response()->json([
            'labels' => $labels,
            'datasets' => [
                ['label' => 'Revenue', 'data' => $revenue],
                ['label' => 'Collections', 'data' => $collections],
                ['label' => 'Sold Plots', 'data' => $soldPlots],
            ]
        ]);
    }
}
