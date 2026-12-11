<div class="alert alert-outline-danger shadow-sm border border-1 border-danger alert-dismissible fade show py-2">
    <div class="d-flex align-items-center">
        <div class="font-35 text-danger"><i class='bx bx-tag-alt'></i>
        </div>
        <div class="ms-3">
            <h6 class="mb-0 text-danger">Important!</h6>
            <div>Make discounts when the customer is tent to pay a number of installments at once! Or if you have special agreement. And note that Discount only applies on the remaining/unpaid amount in a payment schedule.</div>
        </div>
    </div>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<div class="alert alert-light border d-flex gap-4">
    <div>Booking REF : <strong>{{ $booking->bk_reference }}</strong></div>
    <div>Customer : <strong>{{ $booking->bookingUser->fname.' '.$booking->bookingUser->lname }}</strong></div>
    <div>Balance : <strong>{{ number_format(@$balance, 2) }}</strong></div>
</div>
<div class="row g-3 p-1 rounded shadow-sm border border-1 mt-1 bg-light">
    <input type="hidden" name="bookingId" value="{{ $booking->id }}" readonly>
    <input type="hidden" name="user" value="{{ @$booking->bookingUser->id }}" readonly>
    <input type="hidden" name="plot" value="{{ @$booking->bookingPlot->id }}" readonly>
    <div class="col-md-6 mb-3">
        <label for="type" class="form-label">Discount Type</label>
        <select name="type" class="form-control" id="type" required>
            <option value="">--select type--</option>
            <option value="percent">Percent (%)</option>
            <option value="fixed">Fixed Amount</option>
        </select>
    </div>
    <div class="col-md-6 mb-3">
        <label for="amount" class="form-label">Amount/Value</label>
        <input type="number" class="form-control" name="amount" id="amount" placeholder="Enter amount" step="0.01" required>
    </div>
    <div class="col-md-12 mb-3">
        <label for="reason" class="form-label">Discount Reason</label>
        <input type="text" class="form-control" name="reason" id="reason" placeholder="Enter reason">
    </div>
</div>
