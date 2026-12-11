<div class="alert alert-outline-danger shadow-sm border border-1 border-danger alert-dismissible fade show py-2">
    <div class="d-flex align-items-center">
        <div class="font-35 text-danger"><i class='bx bx-tag-alt'></i>
        </div>
        <div class="ms-3">
            <h6 class="mb-0 text-danger">Important!</h6>
            <div>Before submitting payment make sure the paid amount is correct, any misleading will affect the <b>Payment Schedule Allocation System.</b></div>
        </div>
    </div>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<div class="alert alert-light border d-flex gap-3 table-responsive">
{{--    <div>Booking REF : <strong>{{ $booking->bk_reference }}</strong></div>--}}
    <div>
        <strong>Customer:</strong><br>
        {{ $booking->bookingUser->fname.' '.$booking->bookingUser->lname }}
    </div>
{{--    <div>Balance : <strong>{{ number_format(@$balance, 2) }}</strong></div>--}}
    <div>
        <strong>Total Scheduled:</strong><br>
        {{ number_format($scheduleAmount, 2) }}
    </div>

    <div>
        <strong>Total Paid:</strong><br>
        {{ number_format($paidAmount, 2) }}
    </div>

    <div>
        <strong>Remaining Balance:</strong><br>
        {{ number_format($balance, 2) }}
    </div>

    @if($booking->hasActiveDiscount())
        <div class="text-success">
            <strong>Approved Discount:</strong><br>
            − {{ number_format($booking->totalDiscount(), 2) }}
        </div>
    @endif

    <div class="fw-bold text-primary">
        <strong>Final Payable:</strong><br>
        {{ number_format($booking->finalPayable(), 2) }}
    </div>
</div>
<div class="row g-3 p-1 rounded shadow-sm border border-1 mt-1 bg-light">
    <input type="hidden" name="booking" value="{{ $booking->id }}" readonly>
    <input type="hidden" name="user" value="{{ @$booking->bookingUser->id }}" readonly>
    <input type="hidden" name="plot" value="{{ @$booking->bookingPlot->id }}" readonly>
    <div class="col-md-6">
        <label for="paidAmount" class="form-label">Amount Paid</label>
        @if($booking->hasActiveDiscount())
            <input type="number" class="form-control" name="paid_amount" id="paidAmount" value="{{ $booking->finalPayable() }}" readonly>
            <small class="text-success">
                Partial payments are disabled while discount is active.
            </small>
        @else
            <input type="number" class="form-control" name="paid_amount" id="paidAmount" placeholder="Enter amount" min="1000" step="0.01" required>
        @endif
    </div>
    <div class="col-md-6">
        <label for="payAccount" class="form-label">Account</label>
        <select name="pay_account" class="form-control" id="payAccount" required>
            <option value="">--Select Account--</option>
            @if($accounts->count())
                @foreach($accounts as $account)
                    <option value="{{ $account->id }}">{{ $account->merchant_name ?: 'GENENTER' }} {{ $account->account_number ? ' ('.$account->account_number.')':'(CASH)' }}</option>
                @endforeach
            @endif
        </select>
    </div>
    <div class="col-md-12 mb-2">
        <label for="payReceipt" class="form-label">Attach Receipt</label>
        <input type="file" class="form-control" name="pay_receipt" id="payReceipt" accept=".pdf, .png, .jpg, .jpeg" required>
    </div>
</div>
