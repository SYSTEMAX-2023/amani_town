<?php

namespace App\Http\Controllers;

use App\Models\ApplicationFee;
use App\Models\ApplicationFeePayment;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\PaymentAccount;
use App\Models\PaymentSchedule;
use App\Models\Plot;
use App\Models\PricingStructure;
use App\Models\Terms;
use App\Models\User;
use App\Services\AllocatePaymentService;
use App\Services\PaymentScheduleService;
use Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use DB;
use Exception;
use Illuminate\Contracts\View\Factory;
use Illuminate\Contracts\View\View;
use Illuminate\Foundation\Application;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use RuntimeException;
use Storage;
use Str;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class BookingController extends Controller
{
    /**
     * List bookings
     * @return mixed
     */
    public function index()
    {
        if (!isStaff()){ return redirect('user_dashboard'); }
        $bookings = Booking::with(['bookingUser','bookingPlot','appFeePayments','bookingPayments','schedules'])
            ->orderByRaw("status = 'pending' DESC")
            ->orderBy('updated_at', 'DESC')
            ->get();

        return view('system.pages.bookings.bookings', compact('bookings'));
    }

    /**
     * Store Plot Booking
     * @param Request $request
     * @return JsonResponse|null
     * @throws Throwable
     */
    public function store(Request $request): ?JsonResponse
    {
        $data = $request->validate([
            'payment_receipt' => ['required','file','mimes:pdf,png,jpg,jpeg'],
            'plot' => ['required']
        ]);

        $receiptAttachment = null;
        try {
            DB::beginTransaction();
            $plot = Plot::find($data['plot']);

            //return if plot is no longer available
            if (!$plot || $plot->status !== 'available')
            {
                throw new RuntimeException('The selected plot is no longer available');
            }

            //retrieve prices
            $totalCost = $sqmPrice = null;
            $ps = PricingStructure::where(['category_id'=>$plot->category_id, 'area_id'=>$plot->area_id])->first();
            if (!$ps || $ps->sqm_price < 1)
            {
                throw new RuntimeException('Plot prices not defined');
            }
            if ($ps && $ps->sqm_price && $plot->size_sqm){
                $sqmPrice = $ps->sqm_price;
                $totalCost = $sqmPrice * $plot->size_sqm;
            }

            //save booking
            $booking = Booking::create([
                'bk_reference' => $this->generateBookingRef(),
                'plot_id' => $plot->id,
                'user_id' => Auth::id(),
                'sqm_price' => $sqmPrice,
                'total_cost' => $totalCost,
            ]);

            //save application fee payments
            $receiptAttachment = $request->file('payment_receipt')?->store('receipts', 'public');
            $applicationFeePayment = ApplicationFeePayment::create([
                'attachment' => $receiptAttachment,
                'booking_id' => $booking->id,
                'user_id' => $booking->user_id,
            ]);

            //reserve the plot
            $plot->status = 'reserved';
            $plot->save();

            //notify customer
            $user = User::find($booking->user_id);
            if (!$user){ throw new RuntimeException('Failed to fetch customer details'); }
            $to = $user->email;
            $subject = "Booking Received - {$booking->bk_reference}";
            $body = "Hi {$user->fname}, \nYour booking with reference {$booking->bk_reference} has been received, login to your account for more steps. \n\nThanks!";
            $sendEmail = sendEmail($to, $subject, $body);

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => "Your booking has been successfully sent!",
                'next' => url('user_dashboard'),
            ]);
        }
        catch (Exception $e){
            DB::rollBack();
            if ($receiptAttachment && Storage::disk('public')->exists($receiptAttachment)){
                Storage::disk('public')->delete($receiptAttachment);
            }
            return response()->json([
                'status' => 'error',
                'message' => "Operation failed: {$e->getMessage()}",
            ], 500);
        }
    }

    /**
     * User check out page
     * @param $plotId
     * @return mixed
     */
    public function checkOut($plotId)
    {
        if (!Auth::check()){
            session(['plot' => $plotId]);
            return redirect('register');
        }
        //$id = base64_decode($plotId);
        $plot = Plot::with(['plotArea'])->find($plotId);
        $price = PricingStructure::where(['category_id'=>$plot->category_id, 'area_id'=>$plot->area_id])->first();
        $plotPrice = 0;
        if ($price && $price->sqm_price && $plot->size_sqm){
            $plotPrice = $price->sqm_price * $plot->size_sqm;
        }
        //$applicationFee = PriceStructure::first();
        $applicationFee = ApplicationFee::first();
        //$accounts = BankAccount::all();
        $accounts = PaymentAccount::whereNotNull('account_number')->get();
        $terms = Terms::where('type', 'term')->first();

        return view('website.check_out', compact('plot','applicationFee','accounts','plotPrice', 'terms'));
    }

    /**
     * Show rejection reason
     * @param $booking
     * @return mixed
     */
    public function rejectBooking($booking)
    {
        return view('system.pages.bookings.reject_reason', compact('booking'));
    }

    /**
     * Approve Booking and notify the customer
     * also generate payment schedules
     * @param PaymentScheduleService $service
     * @param Request $request
     * @return JsonResponse
     */
    public function approveBooking(PaymentScheduleService $service, Request $request): ?JsonResponse
    {
        $request->validate([
            'total_cost_words' => ['required', 'string'],
            'paid_amount' => ['required', 'numeric'],
            'pay_account' => ['required', 'numeric'],
        ]);

        try {
            DB::beginTransaction();
            $booking = Booking::find($request->booking);
            if (!$booking){ throw new RuntimeException('Booking not found'); }

            $plot = Plot::find($booking->plot_id);
            if (!$plot || $plot->size_sqm < 1){ throw new RuntimeException('The booked plot has no defined size'); }

            $ps = PricingStructure::where(['category_id'=>$plot->category_id, 'area_id'=>$plot->area_id])->first();
            if (!$ps || !$ps->sqm_price){ throw new RuntimeException('Plot has no price structure, set price first'); }

            //update booking
            $totalCost = $booking->total_cost ?? $ps->sqm_price * $plot->size_sqm;
            $sqmPrice = $booking->sqm_price ?? $ps->sqm_price;
            $booking->status = 'approved';
            $booking->reject_reason = 'Approved';
            $booking->sqm_price = $sqmPrice;
            $booking->total_cost = $totalCost;
            $booking->total_cost_words = $request->total_cost_words;
            $booking->save();

            //update application fee payment
            $appFeePayment = ApplicationFeePayment::where(['booking_id'=>$booking->id, 'user_id'=>$booking->user_id])->first();
            if (!$appFeePayment){ throw new RuntimeException('Failed to fetch payment details'); }
            $appFeePayment->amount = $request->paid_amount;
            $appFeePayment->status = 'paid';
            $appFeePayment->pay_account = $request->pay_account;
            $appFeePayment->save();

            //update plot status
            $plot->status = 'booked';
            $plot->save();

            //generate payment schedules
            $service->generatePaymentSchedule($booking, $appFeePayment->updated_at);

            //notify customer about booking approval
            $user = User::find($booking->user_id);
            if (!$user){ throw new RuntimeException('Failed to fetch customer details'); }
            $to = $user->email;
            $subject = "Booking Approved - {$booking->bk_reference}";
            $body = "Hi {$user->fname}, \nYour booking with reference {$booking->bk_reference} has been approved, login to your account to view payment schedules";
            $sendEmail = sendEmail($to, $subject, $body);

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Booking successfully approved!',
            ], 200);
        }
        catch (Exception $e)
        {
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'message' => "Operation failed: {$e->getMessage()}",
            ], 500);
        }
    }

    /**
     * Show edit cost in words
     * @param $id
     * @return mixed
     */
    public function showEditCostWordsForm($id)
    {
        $booking = Booking::with('schedules')->find($id);
        return view('system.pages.bookings.edit_cost_words', compact('booking'));
    }

    /**
     * Save cost words
     * @param Request $request
     * @return JsonResponse|null
     */
    public function updateCostWords(Request $request): ?JsonResponse
    {
        $request->validate([
            'booking' => ['required','integer'],
            'total_cost_words' => ['required','string'],
        ]);

        try {
            $booking = Booking::find($request->booking);
            if (!$booking){ throw new RuntimeException('Booking not found'); }

            $booking->total_cost_words = $request->total_cost_words;
            $booking->save();

            return response()->json([
                'status' => 'success',
                'message' => 'Successfully updated'
            ], 200);
        }
        catch (Exception $e)
        {
            return response()->json([
                'status' => 'error',
                'message' => "Operation failed: {$e->getMessage()}"
            ], 500);
        }
    }

    /**
     * Show receive payment form
     * @param $bookingId
     * @return mixed
     */
    public function showReceivePaymentForm($bookingId)
    {
        $booking = Booking::with(['bookingUser','bookingPlot','schedules'])->find($bookingId);
        $accounts = PaymentAccount::all();
        $scheduleAmount = $booking->schedules->sum('amount') ?: 0;
        $paidAmount = $booking->schedules->sum('amount_paid') ?: 0;
        $balance = $scheduleAmount - $paidAmount;
        return view('system.pages.bookings.receive_payment_form', compact('booking','accounts','scheduleAmount','paidAmount','balance'));
    }

    /**
     * Show discount form
     * @param $bookingId
     * @return mixed
     */
    public function showDiscountForm($bookingId)
    {
        $booking = Booking::with(['bookingUser','bookingPlot','schedules'])->find($bookingId);
        $accounts = PaymentAccount::all();
        $scheduleAmount = $booking->schedules->sum('amount') ?: 0;
        $paidAmount = $booking->schedules->sum('amount_paid') ?: 0;
        $balance = $scheduleAmount - $paidAmount;
        return view('system.pages.bookings.add_discount_form', compact('booking','accounts','scheduleAmount','paidAmount','balance'));
    }

    /**
     * Show charge form
     * @param $bookingId
     * @return mixed
     */
    public function showChargeForm($bookingId)
    {
        $booking = Booking::with(['bookingUser','bookingPlot'])->find($bookingId);
        return view('system.pages.bookings.add_charge_form', compact('booking'));
    }

    /**
     * Edit discount form
     * @param Booking $booking
     * @return Factory|View|Application|\Illuminate\View\View|object
     */
    public function showEditDiscountForm(Booking $booking)
    {
        return view('system.pages.bookings.edit_discount_form', compact('booking'));
    }

    /**
     * Show due extension form
     * @param Booking $booking
     * @return mixed
     */
    public function showExtensionForm(Booking $booking)
    {
        return view('system.pages.bookings.due_extension_form', compact('booking'));
    }

    /**
     * Store due extension
     */
    public function storeExtension(Request $request, Booking $booking): JsonResponse
    {
        $request->validate([
            'from_date' => ['required', 'date', 'after_or_equal:today'],
            'duration'  => ['required', 'integer', 'min:1'],
        ]);

        try {
            DB::beginTransaction();

            $duration = (int) $request->input('duration');

            $booking->dueExtension()->updateOrCreate(
                ['booking_id' => $booking->id],
                [
                    'from_date' => $request->from_date,
                    'to_date'   => Carbon::parse($request->from_date)->addDays($duration),
                ]
            );

            DB::commit();

            return response()->json([
                'status'  => 'success',
                'message' => 'Due date successfully saved!',
            ]);

        } catch (Exception $e) {
            DB::rollBack();

            return response()->json([
                'status'  => 'error',
                'message' => 'Operation failed: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Approve/Process discount
    */
    public function approveEarlySettlementDiscount(Request $r, Booking $booking): ?JsonResponse
    {
        $data = $r->validate([
            'type'      => ['required','in:percent,fixed'],
            'amount'    => ['numeric','min:0'],
            'reason'    => ['nullable','string','max:255'],
        ]);

        try {
            $remaining = $booking->schedules()
                ->whereIn('status',['pending','partial'])
                ->sum(DB::raw('amount - amount_paid'));

            if ($remaining <= 0) {
                abort(400, 'Booking already fully paid.');
            }

            //only one discount is allowed
            if ($booking->hasActiveDiscount())
            {
                abort(400, 'Booking already has a discount.');
            }

            // compute discount
            if ($data['type'] === 'percent') {
                if ($data['amount'] <= 0 || $data['amount'] > 100) {
                    abort(400, 'Discount percent cannot be less than 1 or greater than 100.');
                }
                $discount = round(($data['amount'] / 100) * $remaining, 2);
            } else {
                if ($data['amount'] <= 0 || $data['amount'] > $remaining) {
                    abort(400, "Discount amount cannot be less than 1 or greater than $remaining.");
                }
                $discount = round($data['amount'], 2);
            }

            $booking->discounts()->create([
                'amount'       => $discount,
                'reason'       => $data['reason'] ?? null,
                'approved_by'  => auth()->id(),
                'approved_at'  => now(),
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'Discount approved successfully.',
            ]);
        }
        catch (Exception $e){
            return response()->json([
                'status' => 'error',
                'message' => "Operation failed: {$e->getMessage()}"
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Admin process payment on behalf of customer
     * @param AllocatePaymentService $service
     * @param Request $request
     * @return JsonResponse|null
     * @throws Throwable
     */
    public function receivePayment(AllocatePaymentService $service, Request $request): ?JsonResponse
    {
        $request->validate([
            'booking' => ['required','int'],
            'user' => ['required','int'],
            'plot' => ['required','int'],
            'paid_amount' => ['required','numeric'],
            'pay_account' => ['required','int'],
            'pay_receipt' => ['required','file','mimes:pdf,png,jpg,jpeg'],
        ]);

        $path = null;
        try {
            DB::beginTransaction();
            $path = $request->file('pay_receipt')?->store('receipts', 'public');
            $payRef = new PaymentController();

            $booking = Booking::with('schedules')->find($request->booking);
            if(!$booking){ abort(404, 'Booking not found.'); }

            // if booking has discount user must pay exact discounted payable/all remaining installments at once
            if ($booking->hasActiveDiscount()) {
                //$required = round($booking->discountedPayable(), 2);
                $required = round($booking->finalPayable(), 2);
                $paid     = round($request->paid_amount, 2);

                if ($paid !== $required) {
                    return response()->json([
                        'message' => "Discounted booking requires full settlement, the required amount is $required.",
                    ], 422);
                }
            }

            $payment = Payment::create([
                'amount' => $request->paid_amount,
                'booking_id' => $request->booking,
                'plot_id' => $request->plot,
                'user_id' => $request->user,
                'paid_at' => now(),
                'pay_account' => $request->pay_account,
                'reference' => $payRef->generatePaymentRef(),
                'attachment' => $path,
                'status' => 'approved',
                'description' => 'Approved',
                'created_by' => Auth::id(),
                'updated_by' => Auth::id(),
            ]);

            //allocate paid amount to pending schedules
            $service->allocate($payment);

            //if booking has discount and payments 'settled' update booking
            if ($booking->hasActiveDiscount() && $booking->finalPayable() == 0) {
                $booking->update([
                    'settled'    => true,
                    'settled_at'=> now(),
                ]);
            }

            $user = User::find($payment->user_id);
            if (!$user){ throw new RuntimeException('Failed to fetch customer details'); }
            DB::commit();

            $to = $user->email;
            $subject = "Payment Approved - {$payment->reference}";
            $body = "Hi {$user->fname}, \nYour payment with reference {$payment->reference} has been approved.";
            $sendEmail = sendEmail($to, $subject, $body);

            return response()->json([
                'status' => 'success',
                'message' => 'Payment successfully approved!',
            ], 200);
        }
        catch (Exception $e){
            DB::rollBack();
            if($path && Storage::disk('public')->exists($path)){
                Storage::disk('public')->delete($path);
            }
            return response()->json([
                'status' => 'error',
                'message' => "Operation failed: {$e->getMessage()}"
            ], 500);
        }
    }

    /**
     * Reject Booking and Notify the customer
     * @param Request $request
     * @return JsonResponse|null
     * @throws Throwable
     */
    public function updateReason(Request $request): ?JsonResponse
    {
        $request->validate([
            'reject_reason' => ['required','string','min:5']
        ]);

        try {
            DB::beginTransaction();

            //update booking
            $booking = Booking::find($request->booking_id);
            if (!$booking){ throw new RuntimeException('Booking not found'); }
            $booking->status = 'rejected';
            $booking->reject_reason = $request->reject_reason;
            $booking->save();

            //update application fee payment
            $appFee = ApplicationFeePayment::where(['booking_id' => $booking->id, 'user_id' => $booking->user_id])->first();
            if (!$appFee){ throw new RuntimeException('Failed to fetch application fee details'); }
            $appFee->amount = null;
            $appFee->status = 'pending';
            $appFee->save();

            //return the plot to the market
            $plot = Plot::find($booking->plot_id);
            if (!$plot){ throw new RuntimeException('Failed to fetch plot details'); }
            $plot->status = 'available';
            $plot->save();

            //notify the customer about this action
            $user = User::find($booking->user_id);
            if (!$user){ throw new RuntimeException('Failed to fetch customer details'); }
            $to = $user->email;
            $subject = "Booking Rejected - {$booking->bk_reference}";
            $body = "Hi {$user->fname}, \nYour booking with reference {$booking->bk_reference} has been rejected with the reason - {$request->reject_reason}";
            $sendEmail = sendEmail($to, $subject, $body);

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Booking successfully rejected!',
            ], 200);
        }
        catch (Exception $e){
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'message' => "Operation failed: {$e->getMessage()}",
            ], 500);
        }
    }

    /**
     * Show a payment schedule for a specific booking
     * @param $bookingId
     * @return mixed
     */
    public function showSchedule($bookingId)
    {
        $booking = Booking::find($bookingId);
        $plot = Plot::find($booking->plot_id);
        $schedules = $booking->schedules()->orderBy('period_number')->get();

        $totalScheduled = $schedules->sum('amount');
        $totalPaid      = $schedules->sum('amount_paid');

        $remaining      = $totalScheduled - $totalPaid;
        $totalDiscount  = $booking->discounts()->sum('amount'); // payment_discounts
        $extraCharges  = $booking->charges()->sum('amount');
        //$payable        = max(0, $remaining - $totalDiscount);
        $payable        = $booking->finalPayable();
        return view('system.pages.bookings.load_payment_schedule', compact('schedules','booking','plot','totalScheduled','totalPaid','payable','remaining','totalDiscount','extraCharges'));
    }

    /**
     * Download the payment schedule
     * @param $bookingId
     * @return mixed
     */
    public function downloadPaymentSchedule($bookingId)
    {
        $booking = Booking::with(['bookingUser'])->find($bookingId);
        $plot = Plot::find($booking->plot_id);
        $schedules = $booking->schedules()->orderBy('period_number')->get();

        $totalScheduled = $schedules->sum('amount');
        $totalPaid      = $schedules->sum('amount_paid');

        $remaining      = $totalScheduled - $totalPaid;
        $totalDiscount  = $booking->discounts()->sum('amount'); // payment_discounts
        $extraCharges  = $booking->charges()->sum('amount');
        //$payable        = max(0, $remaining - $totalDiscount);
        $payable        = $booking->finalPayable();

        // Check if download is requested
        if (request()->has('download') && request()->download === 'pdf') {
            $pdf = Pdf::loadView('system.schedules', compact('schedules', 'booking', 'plot','totalScheduled','totalPaid','payable','remaining','totalDiscount','extraCharges'));

            return $pdf->download('payment-schedule-' . $booking->bk_reference . '.pdf');
        }

        return view('system.schedules', compact('schedules','booking','plot'));
    }

    /**
     * Show approve booking form
     * @param $bookingId
     * @return mixed
     */
    public function showApproveBookingForm($bookingId)
    {
        $booking = Booking::with('bookingPlot')->find($bookingId);
        $accounts = PaymentAccount::all();
        $appFee = ApplicationFee::first();
        $priceStructure = PricingStructure::where([
            'area_id'=>$booking->bookingPlot->area_id,
            'category_id'=>$booking->bookingPlot->category_id
        ])->first();
        return view('system.pages.bookings.load_approve_form', compact('accounts','booking','priceStructure','appFee'));
    }

    /**
     * Show booking form (Internal/Office booking)
     * @param $plotId
     * @return mixed
     */
    public function showBookingForm($plotId)
    {
        $plot = Plot::find($plotId);
        $priceStructure = PricingStructure::where([
            'area_id'=>$plot->area_id,
            'category_id'=>$plot->category_id
        ])->first();
        $appFee = ApplicationFee::first();
        $customers = User::where(['user_type'=>'customer', 'status'=>'active'])->get();
        $accounts = PaymentAccount::all();
        return view('system.pages.bookings.internal_booking', compact('plot','customers','priceStructure','accounts','appFee'));
    }

    public function storeInternalBooking(AllocatePaymentService $service, PaymentScheduleService $svc, Request $request): ?JsonResponse
    {
        $request->validate([
            'customer' => ['required', 'int'],
            'plot' => ['required', 'int'],
            'total_cost_words' => ['required', 'string'],
            'app_fee_amount' => ['required', 'numeric'],
            'app_fee_account' => ['required', 'int'],
            'install_account' => ['required', 'int'],
            'app_fee_receipt' => ['required', 'file','mimes:pdf,png,jpg,jpeg'],
            'install_amount' => ['required', 'numeric'],
            'install_receipt' => ['required', 'file','mimes:pdf,png,jpg,jpeg'],
        ]);

        $appFeeReceipt = null;
        $installmentReceipt = null;
        try {
            DB::beginTransaction();

            $plot = Plot::find($request->plot);
            if (!$plot || $plot->size_sqm < 1){ throw new RuntimeException('The selected plot has no defined size'); }

            $ps = PricingStructure::where(['area_id'=>$plot->area_id, 'category_id'=>$plot->category_id])->first();
            if (!$ps || $ps->sqm_price < 1){ throw new RuntimeException('Plot has no price structure, set price first'); }

            //save booking
            $bookingCost = $ps->sqm_price * $plot->size_sqm;
            $booking = Booking::create([
                'bk_reference' => $this->generateBookingRef(),
                'plot_id' => $request->plot,
                'user_id' => $request->customer,
                'status' => 'approved',
                'reject_reason' => 'Approved',
                'sqm_price' => $ps->sqm_price,
                'total_cost' => $bookingCost,
                'total_cost_words' => $request->total_cost_words
            ]);

            //save application fee payment
            $appFeeReceipt = $request->file('app_fee_receipt')?->store('receipts', 'public');
            $applicationFeePayment = ApplicationFeePayment::create([
                'attachment' => $appFeeReceipt,
                'booking_id' => $booking->id,
                'user_id' => $booking->user_id,
                'status' => 'paid',
                'pay_account' => $request->app_fee_account,
                'amount' => $request->app_fee_amount,
            ]);

            //update plot status
            $plot = Plot::find($booking->plot_id);
            $plot->status = 'booked';
            $plot->save();

            //generate payment schedule
            $svc->generatePaymentSchedule($booking, $applicationFeePayment->updated_at);

            //save the initial installment payment
            if ($request->install_amount > 0)
            {
                $payRef = new PaymentController();
                $installmentReceipt = $request->file('install_receipt')?->store('receipts', 'public');
                $payment = Payment::create([
                    'amount' => $request->install_amount,
                    'booking_id' => $booking->id,
                    'plot_id' => $booking->plot_id,
                    'user_id' => $booking->user_id,
                    'paid_at' => now(),
                    'pay_account' => $request->install_account,
                    'reference' => $payRef->generatePaymentRef(),
                    'attachment' => $installmentReceipt,
                    'status' => 'approved',
                    'description' => 'Approved',
                    'created_by' => Auth::id(),
                    'updated_by' => Auth::id(),
                ]);

                //allocate paid amount to pending schedules
                $service->allocate($payment);
            }

            $user = User::find($booking->user_id);
            if (!$user){ throw new RuntimeException('Failed to fetch customer details'); }
            DB::commit();

            //Notify the user on his booking creation
            $to = $user->email;
            $subject = "Booking Approved - {$booking->bk_reference}";
            $body = "Hi {$user->fname}, \nYour booking with reference {$booking->bk_reference} has been approved.";
            $sendEmail = sendEmail($to, $subject, $body);

            return response()->json([
                'status' => 'success',
                'message' => 'Booking successfully created!',
            ]);
        }
        catch (Exception $e){
            DB::rollBack();
            if($appFeeReceipt || $installmentReceipt){
                if (Storage::disk('public')->exists($appFeeReceipt)) Storage::disk('public')->delete($appFeeReceipt);
                if (Storage::disk('public')->exists($installmentReceipt)) Storage::disk('public')->delete($installmentReceipt);
            }
            return response()->json([
                'status' => 'error',
                'message' => "Operation failed: {$e->getMessage()}"
            ], 500);
        }
    }

    /**
     * Update discount
     */
    public function storeEditDiscount(Request $r, Booking $booking): ?JsonResponse
    {
        $data = $r->validate([
            'amount'    => ['required','numeric','min:0'],
            'reason'    => ['nullable','string','max:255'],
        ]);

        try {
            //$remaining = $booking->discountedPayable();
            $remaining = $booking->finalPayable();

            if ($remaining <= 0) {
                abort(400, 'Booking already fully paid.');
            }

            if ($data['amount'] <= 0 || $data['amount'] > $remaining) {
                abort(400, "Discount amount cannot be less than 1 or greater than $remaining.");
            }

            $discount = $booking->discounts?->first();
            if (!$discount){
                abort(400, 'Discount not found.');
            }

            $discount->update([
                'amount'       => round($data['amount'], 2),
                'reason'       => $data['reason'] ?? null,
                'approved_by'  => auth()->id(),
                'approved_at'  => now(),
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'Discount updated successfully.',
            ]);
        }
        catch (Exception $e){
            return response()->json([
                'status' => 'error',
                'message' => "Operation failed: {$e->getMessage()}"
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Remove Discount
    */
    public function removeDiscount(Booking $booking): ?JsonResponse
    {
        try {
            DB::beginTransaction();
            $discount = $booking->discounts()->first();

            if ($booking->settled) {
                abort(403, 'Discount cannot be removed after booking is settled.');
            }

            if (!$discount) {
                abort(400, 'Discount not found.');
            }

            $discount->delete();

            DB::commit();
            return response()->json([
                'status' => 'success',
                'message' => 'Discount removed. Partial payments are now allowed.'
            ]);
        }
        catch (Exception $e){
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'message' => "Operation failed: {$e->getMessage()}"
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    /**
     * Add a new charge to a booking
     * @param Request $request
     * @param Booking $booking
     * @return JsonResponse|null
     */
    public function addCharge(Request $request, Booking $booking): ?JsonResponse
    {
        try {
            if ($booking->settled) {
                abort(403, 'Cannot add charges to a settled booking.');
            }

            $data = $request->validate([
                'charge_type' => ['required','string','max:50'],
                'amount'      => ['required','numeric','min:0.01'],
                'description' => ['nullable','string','max:255'],
            ]);

            $booking->charges()->create([
                'charge_type' => $data['charge_type'],
                'amount'      => round($data['amount'], 2),
                'description' => $data['description'] ?? null,
                'created_by'    => auth()->id(),
                'updated_by'    => auth()->id(),
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'Extra charge added to booking.'
            ]);
        }
        catch (Exception $e){
            return response()->json([
                'status' => 'error',
                'message' => "Operation failed: {$e->getMessage()}"
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }


    /**
     * Generate Booking Reference
     * @param int $maxAttempts
     * @return string
     * @throws Exception
     */
    private function generateBookingRef($maxAttempts = 100): string
    {
        $attempts = 0;

        do {
            $ref = strtoupper(Str::random(8));
            $attempts++;

            // Safety check to prevent infinite loop
            if ($attempts >= $maxAttempts) {
                throw new RuntimeException('Failed to generate booking reference after ' . $maxAttempts . ' attempts');
            }

        } while (Booking::where('bk_reference', $ref)->exists());

        return $ref;
    }
}
