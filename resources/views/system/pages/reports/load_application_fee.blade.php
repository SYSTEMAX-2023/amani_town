<div class="row g-3">
    <div class="col-lg-8">
        <div id="print-area">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="m-0 text-uppercase">Application Fee Collections [{{ date('M d, Y', strtotime($start)) }} → {{ date('M d, Y', strtotime($end)) }}]</h6>
                <small class="print-only">
                    Range: {{ $start }} → {{ $end }} • Printed: {{ now()->format('Y-m-d H:i') }}
                </small>
            </div>

            <div class="alert alert-light border d-flex gap-4">
                <div><strong>Payments:</strong> {{ number_format($totals->count_payments ?? 0) }}</div>
                <div><strong>Total Collected:</strong> {{ number_format($totals->total_amount ?? 0, 2) }}</div>
            </div>

            {{-- Table --}}
            <div class="table-responsive">
                <table class="table table-sm align-middle">
                    <thead>
                    <tr>
                        <th>Paid At</th>
                        <th>Booking</th>
                        <th>Customer</th>
                        <th>Area</th>
                        <th>Plot</th>
                        {{--                        <th>Pay Account</th>--}}
{{--                        <th>Ref</th>--}}
                        <th class="text-end">Amount</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($rows as $p)
                        <tr>
                            <td>{{ $p->updated_at?->format('Y-m-d') }}</td>
                            <td>{{ $p->booking?->bk_reference ?? '—' }}</td>
                            <td>{{ trim(($p->user?->fname ?? '').' '.($p->user?->lname ?? '')) ?: '—' }}</td>
                            <td>{{ $p->booking?->bookingPlot?->plotArea?->name ?? '—' }}</td>
                            <td>{{ $p->booking?->bookingPlot?->plot_code ?? '—' }}</td>
                            {{--                            <td>{{ $p->payAccount->merchant_name.' ('.$p->payAccount->account_number ?: 'CASH'.')' ?? '—' }}</td>--}}
{{--                            <td>{{ $p->reference ?? '—' }}</td>--}}
                            <td class="text-end">{{ number_format($p->amount, 2) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center text-muted">No payments found for the selected filters.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            <div class="no-print">
                {{ $rows->links() }}
            </div>
        </div>
    </div>

    {{-- Side breakdowns --}}
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header py-2"><strong>Per Day</strong></div>
            <div class="card-body py-2">
                <ul class="list-unstyled mb-0">
                    @foreach($perDay as $d)
                        <li class="d-flex justify-content-between">
                            <span>{{ \Illuminate\Support\Carbon::parse($d->d)->format('Y-m-d') }}</span>
                            <span>{{ number_format($d->total, 2) }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>

        <div class="card mt-3">
            <div class="card-header py-2"><strong>Per Account</strong></div>
            <div class="card-body py-2">
                <ul class="list-unstyled mb-0">
                    @foreach($perAccount as $a)
                        <li class="d-flex justify-content-between">
                            <span>{{ $a->merchant }} {{ $a->account_number }}</span>
                            <span>{{ number_format($a->total, 2) }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</div>
