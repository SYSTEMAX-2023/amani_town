<?php


namespace App\Services;


use App\Models\CustomerCredit;
use App\Models\Payment;
use App\Models\PaymentAllocation;
use App\Models\PaymentSchedule;
use Illuminate\Support\Facades\DB;

class AllocatePaymentService
{
    public function allocate(Payment $payment): array
    {
        return DB::transaction(function () use ($payment) {

            // 1) Start with available credit for this booking+customer
            $credit = CustomerCredit::firstOrCreate([
                'booking_id' => $payment->booking_id,
                'user_id' => $payment->user_id,
            ], ['balance'=>0]);

            $creditUsed = 0.0;

            // The total money we can allocate right now:
            $pot = round($payment->amount, 2); // cash-only: ignore credit

            // 2) Allocate oldest first within this booking
            // Pull all unpaid/partial schedule rows for THIS booking,
            // oldest first by `period_number`. `lockForUpdate()` prevents race conditions
            // if multiple payments try to update the same schedules at once.
            $schedules = PaymentSchedule::where('booking_id', $payment->booking_id)
                ->whereIn('status',['pending','partial'])
                ->orderBy('period_number')
                ->lockForUpdate()->get();

            // Track totals and a per-installment breakdown for the response payload.
            $allocatedTotal = 0.0;
            $allocations = [];

            foreach ($schedules as $schedule) {

                // Stop if we’ve used up the pot.
                if ($pot <= 0) break;

                // How much this installment still needs = amount - paid so far; round to 2 DP.
                $need = round($schedule->amount - $schedule->amount_paid, 2);
                if ($need <= 0) continue;

                // We can only allocate up to the smaller of (need, pot).
                $alloc = min($need, $pot);

                // Record how much of THIS cash payment covered it
                PaymentAllocation::create([
                    'payment_id' => $payment->id,
                    'payment_schedule_id' => $schedule->id,
                    'allocated_amount' => $alloc,
                ]);

                // Update the schedule’s paid amount and status.
                // Tiny epsilon (0.00001) protects against rounding issues like 49999.999999
                // when comparing to 50000.00.
                $schedule->amount_paid = round($schedule->amount_paid + $alloc, 2);
                if ($schedule->amount_paid + 0.00001 >= $schedule->amount) {
                    $schedule->status = 'paid';
                    $schedule->fully_paid_at = now();
                } else {
                    $schedule->status = 'partial';
                }
                $schedule->save();

                // Add a human-friendly line item to the response.
                $allocations[] = [
                    'period' => $schedule->period_number,
                    'allocated' => $alloc,
                    'status' => $schedule->status,
                    'remaining_on_installment' => round($schedule->amount - $schedule->amount_paid, 2),
                ];

                // Reduce our pot by what we just allocated, and bump running total.
                $pot = round($pot - $alloc, 2);
                $allocatedTotal = round($allocatedTotal + $alloc, 2);
            }

            // 3) Leftover → credit
            // If anything remains in the pot after clearing all periods,
            // stash it back to the customer’s credit wallet for this booking.
            if ($pot > 0) $credit->add($pot);

            // 4) BUILD RESPONSE
            // `cash_allocated` = only the portion of allocations that came from this payment’s cash.
            // `total_allocated` = cash + credit used right now.
            // `credit_added` = leftover stored for next time.
            return [
                'credit_consumed' => $creditUsed,
                'cash_allocated' => min($allocatedTotal, $payment->amount),
                'total_allocated' => $allocatedTotal,
                'credit_added' => max(0, $pot),
                'allocations' => $allocations,
            ];
        });
    }
}
