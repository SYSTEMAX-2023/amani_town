<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Payment;
use App\Models\PaymentAccount;
use App\Models\PaymentAllocation;
use App\Models\PaymentMethod;
use App\Models\Plot;
use App\Models\User;
use App\Services\AllocatePaymentService;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;
use Storage;

class PaymentController extends Controller
{
    /**
     * List all Payments
     */
    public function index()
    {
        $payments = Payment::with(['allocations','booking','plot','customer'])
            ->orderByRaw("status = 'pending' DESC")
            ->orderBy('updated_at', 'DESC')
            ->get();

        return view('system.pages.payments.payments', compact('payments'));
    }

    /**
     * Store Payment
     * @param Request $request
     * @return JsonResponse|null
     * @throws \Throwable
     */
    public function store(Request $request): ?JsonResponse
    {
        $request->validate([
            'payment_receipt' => ['required','file','mimes:pdf,png,jpg,jpeg'],
            'pay_amount' => ['required','numeric','min:1000'],
            'plot' => ['required'],
            'booking' => ['required']
        ]);

        $attachment = null;
        try {
            DB::beginTransaction();

            $booking = Booking::find($request->booking);
            $plot = Plot::find($request->plot);

            if (!$plot) { abort(404, 'Plot not found'); }
            if (!$booking) { abort(404, 'Booking not found'); }

            //$discountedPayable = round($booking->discountedPayable(), 2);
            $finalPayable = round($booking->finalPayable(), 2);
            if ($finalPayable <= 0) { abort(422, 'This booking is already fully settled.'); }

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

            $attachment = $request->file('payment_receipt')?->store('receipts', 'public');

            $payment = Payment::create([
                'reference' => $this->generatePaymentRef(),
                'booking_id' => $request->booking,
                'plot_id' => $request->plot,
                'amount' => $request->pay_amount,
                'user_id' => Auth::id(),
                'created_by' => Auth::id(),
                'updated_by' => Auth::id(),
                'attachment' => $attachment,
                'paid_at' => date('Y-m-d H:i:s')
            ]);

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => "Your payment has been successfully sent!",
            ], 200);
        }
        catch (Exception $e){
            DB::rollBack();
            if ($attachment && Storage::disk('public')->exists($attachment)) Storage::disk('public')->delete($attachment);
            return response()->json([
                'status' => 'error',
                'message' => "Operation failed: {$e->getMessage()}",
            ], 500);
        }
    }

    /**
     * Show payment history of a given booking
     * @param $bookingId
     * @return mixed
     */
    public function paymentHistory($bookingId)
    {
        $payments = Payment::with('booking')->where(['booking_id'=>$bookingId])->latest()->get();
        return view('system.pages.payments.payment_history', compact('payments'));
    }

    /**
     * Show reject reason
     * @param $payment
     * @return mixed
     */
    public function rejectPayment($payment)
    {
        return view('system.pages.payments.reject_payment_form', compact('payment'));
    }

    /**
     * Approve Payment and notify the customer
     * also generate payment allocations on schedules
     * @param AllocatePaymentService $service
     * @param Request $request
     * @return JsonResponse
     */
    public function approvePayment(AllocatePaymentService $service, Request $request)
    {
        $request->validate([
            'paid_amount' => ['required', 'numeric'],
            'pay_account' => ['required', 'numeric'],
        ]);

        try {
            DB::beginTransaction();
            $payment = Payment::find($request->payment);
            if (!$payment){ throw new RuntimeException('Payment not found'); }

            $payment->status = 'approved';
            $payment->description = 'Approved';
            $payment->amount = $request->paid_amount;
            $payment->pay_account = $request->pay_account;
            $payment->updated_by = Auth::id();
            $payment->save();

            //allocate paid amount to pending schedules
            $service->allocate($payment);

            $user = User::find($payment->user_id);
            if (!$user){ throw new RuntimeException('Failed to fetch customer details'); }
            DB::commit();

            $to = $user->email;
            $subject = "Payment Approved - {$payment->reference}";
            $body = "Hi {$user->fname}, \n Your payment with reference {$payment->reference} has been approved.";
            $sendEmail = sendEmail($to, $subject, $body);

            return response()->json([
                'status' => 'success',
                'message' => 'Payment successfully approved!',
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
     * Reject Payment and Notify the customer
     * @param Request $request
     * @return JsonResponse
     */
    public function updateReason(Request $request)
    {
        $request->validate([
            'reject_reason' => ['required','string','min:5']
        ]);

        try {
            DB::beginTransaction();

            $payment = Payment::find($request->payment_id);
            if (!$payment){ throw new RuntimeException('Payment not found'); }

            $payment->status = 'rejected';
            $payment->description = $request->reject_reason;
            $payment->save();

            $user = User::find($payment->user_id);
            if (!$user){ throw new RuntimeException('Failed to fetch customer details'); }

            DB::commit();

            $to = $user->email;
            $subject = "Payment Rejected - {$payment->reference}";
            $body = "Hi {$user->fname}, \n Your payment with reference {$payment->reference} has been rejected with the reason - {$request->reject_reason}";
            $sendEmail = sendEmail($to, $subject, $body);

            return response()->json([
                'status' => 'success',
                'message' => 'Payment successfully rejected!',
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
     * Show approve payment form
     * @param $paymentId
     * @return mixed
     */
    public function showApprovePaymentForm($paymentId)
    {
        $payment = Payment::find($paymentId);
        //$methods = PaymentMethod::all();
        $accounts = PaymentAccount::all();
        return view('system.pages.payments.approve_payment_form', compact('accounts','payment'));
    }

    /**
     * Show add payment form
     * @param $bookingId
     * @return mixed
     */
    public function showAddPaymentForm($bookingId)
    {
        $booking = Booking::find($bookingId);
        return view('system.pages.payments.add_payment_form', compact('booking'));
    }

    /**
     * Show payment allocations for a specific payment
     * @param $paymentId
     * @return mixed
     */
    public function showAllocations($paymentId)
    {
        $payment = Payment::with(['allocations'])->find($paymentId);
        return view('system.pages.payments.payment_allocations', compact('payment'));
    }

    /**
     * Generate Payment Reference
     * @param int $maxAttempts
     * @return string
     * @throws Exception
     */
    public function generatePaymentRef($maxAttempts = 100)
    {
        $attempts = 0;

        do {
            $ref = strtoupper(Str::random(10));
            $attempts++;

            // Safety check to prevent infinite loop
            if ($attempts >= $maxAttempts) {
                throw new RuntimeException('Failed to generate payment reference after ' . $maxAttempts . ' attempts');
            }

        } while (Payment::where('reference', $ref)->exists());

        return $ref;
    }
}
