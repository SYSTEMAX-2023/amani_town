<div class="container py-3">
    <div id="print-area">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <h5 class="m-0 text-uppercase">Sales Revenue Report [{{ date('M d, Y', strtotime($start)) }} → {{ date('M d, Y', strtotime($end)) }}]</h5>
            <a class="btn btn-sm btn-outline-secondary bx-pull-right no-print"
               href="{{ route('reports.revenue.export', request()->except('page')) }}">
                <i class="bx bxs-file-export"></i> Export
            </a>

            {{--            <a href="javascript:;" class="btn btn-sm btn-dark bx-pull-right no-print" onclick="printReport()">--}}
            {{--                Print--}}
            {{--            </a>--}}
            <small class="print-only">
                Range: {{ $start }} → {{ $end }} • Printed: {{ now()->format('Y-m-d H:i') }}
            </small>
        </div>

        <div class="alert alert-light border d-flex gap-4">
            <div><strong>Total Revenue:</strong> {{ number_format($totals->total_amount ?: 0, 2) }}</div>
            <div><strong>Total Collected:</strong> {{ number_format($totals->total_paid ?: 0, 2) }}</div>
            <div><strong>Total Balance:</strong> {{ number_format($totals->total_balance ?: 0, 2) }}</div>
        </div>

        <div class="table-responsive">
            <table class="table table-sm align-middle">
                <thead>
                <tr>
                    <th>Due Date</th>
                    <th>Booking</th>
                    <th>Customer</th>
                    <th>Plot</th>
                    <th>Installment</th>
                    <th class="text-end">Amount</th>
                    <th class="text-end">Paid</th>
                    <th class="text-end">Balance</th>
                    <th>Status</th>
                    <th>Aging</th>
                </tr>
                </thead>
                <tbody>
                @forelse($rows as $row)
                    @php
                        $balance = round($row->amount - $row->amount_paid, 2);
                        $days = now()->startOfDay()->diffInDays($row->due_date, false);
                        $agingText = $days < 0 ? ('Overdue '.abs($days).'d') : ($days === 0 ? 'Due Today' : 'Due in '.$days.'d');
                        $badge = ['pending'=>'secondary','partial'=>'warning','paid'=>'success'][$row->status] ?? 'secondary';
                    @endphp
                    <tr>
                        <td>{{ $row->due_date->format('Y-m-d') }}</td>
                        <td>{{ $row->booking->bk_reference ?? '—' }}</td>
                        <td>{{ $row->booking->bookingUser->fname.' '.$row->booking->bookingUser->lname ?? '—' }}</td>
                        <td>{{ $row->booking->bookingPlot->plot_code ?? '—' }}</td>
                        <td>{{ $row->period_number }}</td>
                        <td class="text-end">{{ number_format($row->amount, 2) }}</td>
                        <td class="text-end">{{ number_format($row->amount_paid, 2) }}</td>
                        <td class="text-end">{{ number_format($balance, 2) }}</td>
                        <td><span class="badge bg-{{ $badge }}">{{ ucfirst($row->status) }}</span></td>
                        <td>{{ $agingText }}</td>
                    </tr>
                @empty
                    <tr><td colspan="10" class="text-center text-muted">No data for the selected range.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <div class="no-print">
            {{ $rows->links() }}
        </div>
    </div>
</div>
