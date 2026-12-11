<style>
    .paid {
        color: #28a745;
        font-weight: bold;
    }
    .pending {
        color: #f1812b;
        font-weight: bold;
    }
    .partial {
        color: #116197;
        font-weight: bold;
    }
</style>
{{--<div class="alert alert-light border d-flex gap-4">--}}
{{--    <div>Booking : <strong><a href="javascript:;">{{ optional($booking)->bk_reference }}</a></strong></div>--}}
{{--    <div>Plot : <strong>{{ optional($plot)->plot_code }}</strong></div>--}}
{{--</div>--}}
<div class="alert alert-info border d-flex flex-wrap gap-4 mb-3">
    <div>
        <strong>Total Scheduled:</strong><br>
        {{ number_format($totalScheduled, 2) }}
    </div>

    <div>
        <strong>Total Paid:</strong><br>
        {{ number_format($totalPaid, 2) }}
    </div>

    <div>
        <strong>Remaining Balance:</strong><br>
        {{ number_format($remaining, 2) }}
    </div>

    @if($totalDiscount > 0)
        <div class="text-success">
            <strong>Approved Discount:</strong><br>
            − {{ number_format($totalDiscount, 2) }}
        </div>
    @endif

    @if($extraCharges > 0)
        <div class="text-danger">
            <strong>Extra Charges:</strong><br>
            + {{ number_format($extraCharges, 2) }}
        </div>
    @endif

    <div class="fw-bold text-primary">
        <strong>Final Payable:</strong><br>
        {{ number_format($payable, 2) }}
    </div>

    @if($booking->hasDueExtension())
        <div class="text-success">
            <strong>Extended Due Date:</strong><br>
            {{ date('Y-m-d', strtotime($booking->dueExtension?->to_date)) }}
        </div>
    @endif
</div>

<div class="table-responsive">
    <table class="table table-sm table-bordered table-hover">
        <thead>
        <tr>
            <th scope="col">Installment</th>
            <th scope="col">Start Date</th>
            <th scope="col">Due Date</th>
            <th scope="col">Schedule Amount</th>
            <th scope="col">Paid Amount</th>
            <th scope="col">Balance</th>
            <th scope="col">Aging</th>
            <th scope="col">Payment</th>
        </tr>
        </thead>
        <tbody>
            @if($schedules->count())
                @foreach($schedules as $key => $schedule)
                    @php
                        $today = today();
                        $due   = $schedule->due_date->copy()->startOfDay();
                        $days = $today->diffInDays($due);
                    @endphp
                    <tr class="{{ $schedule->status === 'paid' ? 'table-success' : ($schedule->status === 'partial' ? 'table-warning' : 'table-danger') }}">
                        <td>{{ $schedule->period_number }}</td>
                        <td>{{ date('Y-m-d', strtotime($schedule->start_date)) }}</td>
                        <td>{{ date('Y-m-d', strtotime($schedule->due_date)) }}</td>
                        <td class="text-end">{{ number_format($schedule->amount, 2) }}</td>
                        <td class="text-end">{{ number_format($schedule->amount_paid, 2) }}</td>
                        <td class="text-end">{{ number_format($schedule->amount-$schedule->amount_paid, 2) }}</td>
                        <td>
                            @if ($due->lt($today) && $schedule->status !== 'paid')
                                <span class="badge bg-danger">Overdue</span>
                            @elseif($due->equalTo($today))
                                <span class="badge bg-warning text-dark">Today</span>
                            @elseif($due->equalTo($today->copy()->addDay()))
                                <span class="badge bg-info text-dark">Tomorrow</span>
                            @elseif($days <= 5)
                                <span class="badge bg-primary">Near Due</span>
                            @else
                                <span class="badge bg-success">Active</span>
                            @endif
                        </td>
                        <td class="{{ $schedule->status }}">
                            {{ strtoupper($schedule->status) }}
                        </td>
                    </tr>
                @endforeach
                <!-- Total Row -->
{{--                <tr style="font-weight: bold; background-color: #e9ecef;">--}}
{{--                    <td colspan="3" class="text-end">TOTALS:</td>--}}
{{--                    <td class="text-end">{{ number_format($schedules->sum('amount'), 2) }}</td>--}}
{{--                    <td class="text-end">{{ number_format($schedules->sum('amount_paid'), 2) }}</td>--}}
{{--                    <td colspan="3" class="text-center">--}}
{{--                        Balance: {{ number_format($schedules->sum('amount') - $schedules->sum('amount_paid'), 2) }}--}}
{{--                    </td>--}}
{{--                </tr>--}}
                <tr style="font-weight: bold; background-color: #e9ecef;">
                    <td colspan="3" class="text-end">TOTALS:</td>
                    <td class="text-end">{{ number_format($totalScheduled, 2) }}</td>
                    <td class="text-end">{{ number_format($totalPaid, 2) }}</td>
                    <td class="text-end">{{ number_format($remaining, 2) }}</td>
                    <td colspan="2" class="text-center">
                        @if($extraCharges > 0)
                            <div class="text-danger">
                                Extra Charges: + {{ number_format($extraCharges, 2) }}
                            </div>
                        @endif
                        @if($totalDiscount > 0)
                            <div class="text-success">
                                Discount: −{{ number_format($totalDiscount, 2) }}
                            </div>
                        @endif
                        <div class="fw-bold">
                            Payable: {{ number_format($payable, 2) }}
                        </div>
                    </td>
                </tr>
            @else
                <tr>
                    <td colspan="8" class="text-center">No payment schedules found</td>
                </tr>
            @endif
        </tbody>
    </table>
</div>
