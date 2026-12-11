<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Payment Schedule - {{ $booking->bk_reference }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #333;
        }
        .header h4 {
            margin: 0;
            font-size: 18px;
            font-weight: bold;
        }
        .header p {
            margin: 5px 0;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        .table th {
            background-color: #f8f9fa;
            border: 1px solid #dee2e6;
            padding: 8px;
            font-weight: 600;
            text-align: left;
        }
        .table td {
            border: 1px solid #dee2e6;
            padding: 8px;
        }
        .table tbody tr:nth-child(even) {
            background-color: #f8f9fa;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .text-end {
            text-align: right;
        }
        .footer {
            margin-top: 10px;
            /*padding-top: 10px;*/
            border-top: 1px solid #ddd;
            font-size: 10px;
            text-align: center;
        }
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
        .text-success {
            color: #28a745;
        }
        .text-danger {
            color: #b40b1a;
        }
    </style>
</head>
<body>
<div class="header">
    <h4>PAYMENT SCHEDULE</h4>
    <p>Booking Reference: <strong>{{ $booking->bk_reference }}</strong></p>
    <p>Plot: <strong>{{ optional($booking->bookingPlot)->plot_code }}</strong></p>
    <p>Customer: <strong class="text-uppercase">{{ optional($booking->bookingUser)->fname }} {{ optional($booking->bookingUser)->lname }}</strong></p>
    <p>Generated Date: {{ date('Y-m-d H:i:s') }}</p>
</div>

<table class="table">
    <thead>
    <tr>
        <th>Installment</th>
        <th>Start Date</th>
        <th>Due Date</th>
        <th>Schedule Amount</th>
        <th>Paid Amount</th>
        <th>Balance</th>
        <th>Status</th>
    </tr>
    </thead>
    <tbody>
    @if($schedules->count())
        @foreach($schedules as $schedule)
            @php
                $amountDue = $schedule->amount;
                $amountPaid = $schedule->amount_paid;
                $balance = $amountDue - $amountPaid;
            @endphp
            <tr class="{{ $schedule->status === 'paid' ? 'table-success' : ($schedule->status === 'partial' ? 'table-warning' : 'table-danger') }}">
                <td class="text-center">{{ $schedule->period_number }}</td>
                <td>{{ date('Y-m-d', strtotime($schedule->start_date)) }}</td>
                <td>{{ date('Y-m-d', strtotime($schedule->due_date)) }}</td>
                <td class="text-right">{{ number_format($amountDue, 2) }}</td>
                <td class="text-right">{{ number_format($amountPaid, 2) }}</td>
                <td class="text-right">{{ number_format($balance, 2) }}</td>
                <td class="{{ $schedule->status }}">
                    {{ strtoupper($schedule->status) }}
                </td>
            </tr>
        @endforeach
        <!-- Total Row -->
{{--        <tr style="font-weight: bold; background-color: #e9ecef;">--}}
{{--            <td colspan="3" class="text-right">TOTALS:</td>--}}
{{--            <td class="text-right">{{ number_format($schedules->sum('amount'), 2) }}</td>--}}
{{--            <td class="text-right">{{ number_format($schedules->sum('amount_paid'), 2) }}</td>--}}
{{--            <td colspan="2" class="text-center">--}}
{{--                Balance: {{ number_format($schedules->sum('amount') - $schedules->sum('amount_paid'), 2) }}--}}
{{--            </td>--}}
{{--        </tr>--}}
        <tr style="font-weight: bold; background-color: #e9ecef;">
            <td colspan="3" class="text-end">TOTALS:</td>
            <td class="text-end">{{ number_format($totalScheduled, 2) }}</td>
            <td class="text-end">{{ number_format($totalPaid, 2) }}</td>
            <td class="text-end">{{ number_format($remaining, 2) }}</td>
            <td class="text-end">
                @if($extraCharges > 0)
                    <div class="text-danger mb-2">
                        Extra Charges: +{{ number_format($extraCharges, 2) }}
                    </div>
                @endif
                @if($totalDiscount > 0)
                    <div class="text-success mb-2">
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
            <td colspan="7" class="text-center">No payment schedules found</td>
        </tr>
    @endif
    </tbody>
</table>

<div class="footer">
    <p>Generated by System on {{ date('Y-m-d H:i:s') }}</p>
</div>
</body>
</html>
