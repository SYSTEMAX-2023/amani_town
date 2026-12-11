<div class="table-responsive">
    <table class="table table-sm table-hover">
        <thead>
        <tr>
            <th scope="col">SN</th>
            <th scope="col">Date</th>
            <th scope="col">Booking Ref</th>
            <th scope="col">Payment Ref</th>
            <th scope="col">Amount</th>
            <th scope="col">Status</th>
            <th scope="col">Receipt</th>
            <th scope="col">Description</th>
        </tr>
        </thead>
        <tbody>
        @if($payments->count())
            @foreach($payments as $key => $payment)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ date('F d, Y', strtotime($payment->created_at)) }}</td>
                    <td>{{ $payment->booking->bk_reference }}</td>
                    <td>{{ $payment->reference }}</td>
                    <td>{{ number_format($payment->amount ?: 0, 2) }}</td>
                    <td>
                        @if($payment->status === 'pending')
                            <span class="badge p-1 bg-warning border border-1 rounded shadow-sm text-uppercase">{{ $payment->status }}</span>
                        @endif
                        @if($payment->status === 'approved')
                            <span class="badge p-1 bg-success border border-1 rounded shadow-sm text-uppercase">{{ $payment->status }}</span>
                        @endif
                        @if($payment->status === 'rejected')
                            <span class="badge p-1 bg-danger border border-1 rounded shadow-sm text-uppercase">{{ $payment->status }}</span>
                        @endif
                    </td>
                    <td>
                        @if($payment->attachment)
                            <a href="{{ asset('storage/'.$payment->attachment) }}"
                               class="btn btn-sm btn-primary radius-30" download>
                                <i class="bx bx-download"></i>
                            </a>
                        @else
                            N/A
                        @endif
                    </td>
                    <td>{{ $payment->description ?: 'N/A' }}</td>
                </tr>
            @endforeach
        @endif
        </tbody>
    </table>
</div>
