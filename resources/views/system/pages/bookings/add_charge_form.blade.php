<div class="alert alert-light border d-flex gap-4">
    <div>Booking REF : <strong>{{ $booking->bk_reference }}</strong></div>
    <div>Customer : <strong>{{ $booking->bookingUser->fname.' '.$booking->bookingUser->lname }}</strong></div>
    <div>Balance : <strong>{{ number_format(@$booking->finalPayable(), 2) }}</strong></div>
</div>
<div class="row g-3 p-1 rounded shadow-sm border border-1 mt-1 bg-light">
    <input type="hidden" name="bookingId" value="{{ $booking->id }}" readonly>
    <input type="hidden" name="user" value="{{ @$booking->bookingUser->id }}" readonly>
    <input type="hidden" name="plot" value="{{ @$booking->bookingPlot->id }}" readonly>
    <div class="col-md-6 mb-3">
        <label for="type" class="form-label">Charge Type</label>
        <select name="charge_type" class="form-control" id="charge_type" required>
            <option value="">--select type--</option>
            <option value="Penalty">Penalty</option>
            <option value="Facilitation">Facilitation</option>
            <option value="Extra Cost">Extra Cost</option>
        </select>
    </div>
    <div class="col-md-6 mb-3">
        <label for="amount" class="form-label">Amount</label>
        <input type="number" class="form-control" name="amount" id="amount" placeholder="Enter amount" step="0.01" required>
    </div>
    <div class="col-md-12 mb-3">
        <label for="reason" class="form-label">Description</label>
        <input type="text" class="form-control" name="description" id="description" placeholder="Enter description">
    </div>
</div>
