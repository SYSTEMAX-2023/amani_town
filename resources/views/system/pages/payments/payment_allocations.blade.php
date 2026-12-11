<div class="table-responsive">
    <h6>Payment Allocations For Payment Ref : {{ optional($payment)->reference }}</h6>
    <table class="table table-sm table-hover">
        <thead>
        <tr>
            <th scope="col">Date</th>
            <th scope="col">Installment</th>
            <th scope="col">Schedule Amount</th>
            <th scope="col">Allocated Amount</th>
{{--            <th scope="col">Balance</th>--}}
        </tr>
        </thead>
        <tbody>
        @if($payment->allocations->count())
            @foreach($payment->allocations as $allocation)
                @php
                $scheduleAmount = $allocation->schedule->amount;
                $allocatedAmount = $allocation->allocated_amount;
                $balance = $scheduleAmount - $allocatedAmount;
                @endphp
                <tr>
                    <td>{{ date('M-d-Y', strtotime($allocation->created_at)) }}</td>
                    <td>{{ $allocation->schedule->period_number }}</td>
                    <td>{{ number_format($scheduleAmount, 2) }}</td>
                    <td>{{ number_format($allocatedAmount, 2) }}</td>
{{--                    <td>{{ number_format($balance, 2) }}</td>--}}
                </tr>
            @endforeach
        @endif
        </tbody>
    </table>
</div>
