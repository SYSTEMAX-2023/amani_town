<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ ucwords($customer->fname.' '.$customer->lname) }} Profile</title>

    {{-- Prefer a tiny custom stylesheet --}}
{{--    <link rel="stylesheet" href="{{ public_path('pdf/profile.css') }}"/>--}}

    {{-- define minimal CSS inline --}}
    <style>
        * { box-sizing: border-box; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color:#222; }
        h4, h6 { margin: 0 0 6px; }
        .card { border:1px solid #ddd; border-radius:8px; padding:12px; }
        .row { width: 100%; }
        .col { display:inline-block; vertical-align:top; }
        .col-7 { width:58%; }
        .col-5 { width:40%; }
        .mb-2 { margin-bottom:8px; }
        .table { width:100%; border-collapse:collapse; }
        .table th, .table td { border:1px solid #ccc; padding:6px; }
        .table-sm th, .table-sm td { padding:4px; }
        .text-end { text-align:right; }
        .text-center { text-align:center; }
        .badge { display:inline-block; padding:2px 6px; border-radius:4px; font-size:11px; }
        .bg-danger { background:#dc3545; color:#fff; }
        .bg-warning { background:#ffc107; color:#000; }
        .bg-info { background:#0dcaf0; color:#000; }
        .bg-primary { background:#0d6efd; color:#fff; }
        .bg-success { background:#198754; color:#fff; }
        .alert { border:1px solid #e5e5e5; background:#fafafa; padding:6px; }
        .avatar { border-radius:50%; border:1px solid #ddd; }
        .section { margin-bottom:12px; }
        .totals-row { font-weight:bold; background:#e9ecef; }
    </style>
</head>
<body>
<div class="card">
    <div class="section">
        <div class="row">
            <div class="col col-7">
                <table>
                    <tr>
                        <td style="width:140px">
                            <img src="{{ public_path('assets2/images/icons/user.png') }}" class="avatar" width="110" height="110" alt=""/>
                        </td>
                        <td>
                            <h4>{{ strtoupper($customer->fname.' '.$customer->lname.' - Profile') }}</h4>
                            <div>Email : {{ $customer->email }}</div>
                            <div>Phone : {{ $customer->phone }}</div>
                            <div>Registered At : {{ date('d-M-Y', strtotime($customer->created_at)) }}</div>
                        </td>
                    </tr>
                </table>
            </div>
            <div class="col col-5">
                <table class="table table-sm">
                    <tbody>
                    <tr><th>Address:</th><td>{{ ucwords($customer->address) }}</td></tr>
                    <tr><th>Ward:</th>   <td>{{ ucwords($customer->ward) }}</td></tr>
                    <tr><th>District:</th><td>{{ ucwords($customer->district) }}</td></tr>
                    <tr><th>Region:</th> <td>{{ ucwords($customer->region) }}</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="section">
        <h3>1. CUSTOMER BOOKING INFORMATION</h3>
        <div class="alert">
            <span>Bookings : <strong>{{ $customer->booking->count() }}</strong></span>&nbsp;&nbsp;
            <span>Pending : <strong>{{ $customer->booking->where('status','pending')->count() }}</strong></span>&nbsp;&nbsp;
            <span>Approved : <strong>{{ $customer->booking->where('status','approved')->count() }}</strong></span>&nbsp;&nbsp;
            <span>Rejected : <strong>{{ $customer->booking->where('status','rejected')->count() }}</strong></span>
        </div>

        @foreach($customer->booking as $booking)
            <div class="alert">
                <span>Booking REF : <strong>{{ $booking->bk_reference }}</strong></span>&nbsp;&nbsp;
                <span>Plot Number : <strong>{{ $booking->bookingPlot->plot_code }}</strong></span>&nbsp;&nbsp;
                <span>Area Name : <strong>{{ $booking->bookingPlot->plotArea->name }}</strong></span>&nbsp;&nbsp;
                <span>Booking Status : <strong>{{ ucwords($booking->status) }}</strong></span>&nbsp;&nbsp;
                <span>Booking Date : <strong>{{ date('d-M-Y', strtotime($booking->created_at)) }}</strong></span>
            </div>

            @if($booking->schedules->count())
                <h3>Payment Schedules</h3>
                <table class="table table-sm">
                    <thead>
                    <tr>
                        <th>Installment</th><th>Start Date</th><th>Due Date</th>
                        <th class="text-end">Schedule Amount</th>
                        <th class="text-end">Paid Amount</th>
                        <th class="text-end">Balance</th>
                        <th>Aging</th><th>Payment</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($booking->schedules as $schedule)
                        @php
                            $amountDue = $schedule->amount;
                            $amountPaid = $schedule->amount_paid;
                            $balance = $amountDue - $amountPaid;
                            $today = today();
                            $due   = $schedule->due_date->copy()->startOfDay();
                            $days  = $today->diffInDays($due);
                        @endphp
                        <tr>
                            <td>{{ $schedule->period_number }}</td>
                            <td>{{ \Illuminate\Support\Carbon::parse($schedule->start_date)->format('Y-m-d') }}</td>
                            <td>{{ \Illuminate\Support\Carbon::parse($schedule->due_date)->format('Y-m-d') }}</td>
                            <td class="text-end">{{ number_format($amountDue, 2) }}</td>
                            <td class="text-end">{{ number_format($amountPaid, 2) }}</td>
                            <td class="text-end">{{ number_format($balance, 2) }}</td>
                            <td>
                                @if ($due->lt($today))
                                    <span class="badge bg-danger">Overdue</span>
                                @elseif($due->equalTo($today))
                                    <span class="badge bg-warning">Today</span>
                                @elseif($due->equalTo($today->copy()->addDay()))
                                    <span class="badge bg-info">Tomorrow</span>
                                @elseif($days <= 5)
                                    <span class="badge bg-primary">Near Due</span>
                                @else
                                    <span class="badge bg-success">Active</span>
                                @endif
                            </td>
                            <td>{{ strtoupper($schedule->status) }}</td>
                        </tr>
                    @endforeach

                    <tr class="totals-row">
                        <td colspan="3" class="text-end">TOTALS:</td>
                        <td class="text-end">{{ number_format($booking->schedules->sum('amount'), 2) }}</td>
                        <td class="text-end">{{ number_format($booking->schedules->sum('amount_paid'), 2) }}</td>
                        <td colspan="3" class="text-center">
                            Balance: {{ number_format($booking->schedules->sum('amount') - $booking->schedules->sum('amount_paid'), 2) }}
                        </td>
                    </tr>
                    </tbody>
                </table>
            @endif
        @endforeach
    </div>
    @if($customer->nextOfKins->count())
    <div class="section">
        <h3>2. NEXT OF KIN INFORMATION</h3>
        <table class="table table-sm">
            <thead>
            <tr>
                <th>SN</th><th>Name</th><th>Address</th>
                <th class="text-end">Phone</th>
                <th class="text-end">Relation</th>
            </tr>
            </thead>
            <tbody>
            @foreach($customer->nextOfKins as $key => $nok)
                <tr>
                    <td>{{ $key+1 }}</td>
                    <td>{{ $nok->name }}</td>
                    <td>{{ $nok->address }}</td>
                    <td class="text-end">{{ $nok->phone }}</td>
                    <td class="text-end">{{ $nok->relation }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    @endif
</div>
</body>
</html>
