<div class="alert alert-light border d-flex gap-4">
    <div>Booking REF : <strong>{{ $booking?->bk_reference }}</strong></div>
    <div>Customer : <strong>{{ $booking->bookingUser?->fname.' '.$booking->bookingUser?->lname }}</strong></div>
    <div>Balance : <strong>{{ number_format($booking->finalPayable(), 2) }}</strong></div>
</div>
<div class="row g-3 p-1 rounded shadow-sm border border-1 mt-1 bg-light">
    <input type="hidden" name="bookingId" value="{{ $booking->id }}" readonly>
    <div class="col-md-6 mb-3">
        <label for="amount" class="form-label">Discount Amount</label>
        <input type="number" class="form-control" name="amount" id="amount" value="{{ $booking->discounts?->first()?->amount }}" placeholder="Enter amount" step="0.01" required>
    </div>
    <div class="col-md-6 mb-3">
        <label for="reason" class="form-label">Discount Reason</label>
        <input type="text" class="form-control" name="reason" id="reason"  value="{{ $booking->discounts?->first()?->reason }}" placeholder="Enter reason">
    </div>
</div>
