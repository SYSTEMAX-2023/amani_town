<?php
namespace App\Services;

use App\Models\Booking;
use App\Models\PaymentSchedule;
use App\Models\PaymentScheduleSetting;
use App\Models\Plot;
use App\Models\PricingStructure;
use Carbon\Carbon;
use RuntimeException;

class PaymentScheduleService
{
    public function generatePaymentSchedule(Booking $booking, $applicationFeePaidAt = null): void
    {
        $plot = Plot::find($booking->plot_id);
        $ps   = PricingStructure::where([
            'category_id' => $plot->category_id,
            'area_id'     => $plot->area_id,
        ])->first();

        if (!$ps || !$ps->sqm_price) {
            throw new RuntimeException('Plot has no price structure.');
        }

        // Load settings (there should be one row; fallback to defaults if not)
        $settings = PaymentScheduleSetting::where('area_id',$plot->area_id)->first();
        // defaults
        $initialPercent = $settings->initial_pay_percent ?? 0.0;            // e.g. 10 (for 10%)
        $initialPeriod   = (int) ($settings->initial_pay_period ?? 0);       // e.g. 2
        $initialUnit     = $settings->initial_pay_period_unit ?? 'days';    // 'days'|'months'
        $installments    = (int) ($settings->installment_period ?? 12);     // e.g. 10 or 12
        $installUnit     = $settings->installment_period_unit ?? 'months';  // 'months'|'years'

        // Source date for schedule start: application fee paid date if provided, else booking updated_at
        $start = $applicationFeePaidAt
            ? Carbon::parse($applicationFeePaidAt)->startOfDay()
            : Carbon::parse($booking->updated_at)->startOfDay();

        // Total price
        $total = round($ps->sqm_price * (float)$plot->size_sqm, 2);

        // Idempotent: remove existing schedules for this booking (re-approval)
        PaymentSchedule::where('booking_id', $booking->id)->delete();

        $rows = [];
        $periodNumber = 1;

        // 1) Create initial installment if initialPercent > 0
        $initialAmount = 0.0;
        if ($initialPercent > 0) {
            // percent value may be stored as 10 for 10%
            $initialAmount = round(($initialPercent / 100.0) * $total, 2);

            $initialStart = $start->copy();
            // compute end date for initial installment based on unit
            if ($initialUnit === 'days') {
                $initialEnd = $initialStart->copy()->addDays($initialPeriod)->subDay();
            } else { // months
                $initialEnd = $initialStart->copy()->addMonthsNoOverflow($initialPeriod)->subDay();
            }

            $rows[] = [
                'booking_id'    => $booking->id,
                'plot_id'       => $plot->id,
                'user_id'       => $booking->user_id,
                'period_number' => $periodNumber++,
                'start_date'    => $initialStart,
                'due_date'      => $initialEnd,
                'amount'        => $initialAmount,
                'status'        => 'pending',
                'created_at'    => now(),
                'updated_at'    => now(),
            ];
        }

        // 2) Remaining amount to split among installments
        $leftover = round($total - $initialAmount, 2);
        if ($leftover < 0) $leftover = 0.0; // defensive

        // If installments is zero or negative, treat as single remainder installment
        $installCount = $installments > 0 ? $installments : 1;

        // Determine per-installment base and last (to adjust rounding)
        // For money safety: compute base as floor(leftover/installCount *100)/100, then last = leftover - base*(installCount-1)
        $base = floor(($leftover / $installCount) * 100) / 100;
        $last = round($leftover - ($base * ($installCount - 1)), 2);

        // For scheduling the installments we need a "cursor" date:
        // Start after the initial installment period, i.e., the next day after initial's due_date if initial exists,
        // otherwise start at $start.
        $cursor = $start->copy();
        if ($initialPercent > 0) {
            // cursor becomes the day after the initial end
            $cursor = $rows[0]['due_date']->copy()->addDay();
        }

        // Build installment rows
        for ($i = 1; $i <= $installCount; $i++) {
            // period start date for this installment
            $periodStart = $cursor->copy();

            // compute due date depending on installUnit:
            if ($installUnit === 'years') {
                $dueDate = $periodStart->copy()->addYearsNoOverflow(1)->subDay(); // each installment spans 1 year
                // but if the installment period means e.g. 2 years between installments, you'd want addYearsNoOverflow($n)
                // We assume installments are contiguous units; to space them use addYearsNoOverflow($n)
            } else { // months
                $dueDate = $periodStart->copy()->addMonthNoOverflow()->subDay();
            }

            // amount: base for all except last which gets 'last' computed earlier
            $amount = ($i < $installCount) ? $base : $last;

            $rows[] = [
                'booking_id'    => $booking->id,
                'plot_id'       => $plot->id,
                'user_id'       => $booking->user_id,
                'period_number' => $periodNumber++,
                'start_date'    => $periodStart,
                'due_date'      => $dueDate,
                'amount'        => $amount,
                'status'        => 'pending',
                'created_at'    => now(),
                'updated_at'    => now(),
            ];

            // advance cursor for next installment
            if ($installUnit === 'years') {
                $cursor = $periodStart->copy()->addYearsNoOverflow(1);
            } else {
                $cursor = $periodStart->copy()->addMonthNoOverflow();
            }
        }

        // Insert all rows in a single query for efficiency
        foreach (array_chunk($rows, 200) as $chunk) {
            // convert Carbon objects to strings for DB
            $chunk = array_map(function($r) {
                $r['start_date'] = Carbon::parse($r['start_date'])->toDateString();
                $r['due_date']   = Carbon::parse($r['due_date'])->toDateString();
                return $r;
            }, $chunk);
            PaymentSchedule::insert($chunk);
        }
    }

//    public function generatePaymentSchedule(Booking $booking): void
//    {
//        $plot     = Plot::find($booking->plot_id);
//        $ps       = PricingStructure::where(['category_id'=>$plot->category_id, 'area_id'=>$plot->area_id])->first();
//        if (!$ps || !$ps->sqm_price) throw new RuntimeException('Plot has no price structure.');
//
//        $start    = Carbon::parse($booking->updated_at)->startOfDay();
//        $total    = round($ps->sqm_price * (float)$plot->size_sqm, 2);
//
//        $base     = floor(($total/12)*100)/100;
//        $last     = round($total - ($base*11), 2);
//
//        // Idempotent: clear old if re-approving etc
//        PaymentSchedule::where('booking_id',$booking->id)->delete();
//
//        for ($i=1; $i<=12; $i++) {
//            $periodStart = $start->copy()->addMonthsNoOverflow($i-1);
//            $dueDate     = $periodStart->copy()->addMonthNoOverflow()->subDay();
//
//            PaymentSchedule::create([
//                'booking_id'    => $booking->id,
//                'plot_id'       => $plot->id,
//                'user_id'   => $booking->user_id,
//                'period_number' => $i,
//                'start_date'    => $periodStart,
//                'due_date'      => $dueDate,
//                'amount'        => $i<12 ? $base : $last,
//                'status'        => 'pending',
//            ]);
//        }
//    }
}

