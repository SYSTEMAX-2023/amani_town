<div class="alert alert-outline-danger shadow-sm border border-1 border-danger alert-dismissible fade show py-2">
    <div class="d-flex align-items-center">
        <div class="font-35 text-danger"><i class='bx bx-tag-alt'></i>
        </div>
        <div class="ms-3">
            <h6 class="mb-0 text-danger">Warning!</h6>
            <div>Please make sure you enter exactly amount as occurred on your receipt</div>
        </div>
    </div>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<input type="hidden" name="booking" value="{{ $booking->id }}" readonly>
<input type="hidden" name="plot" value="{{ $booking->plot_id }}" readonly>
{{--<h6>BOOKING REF : {{ $booking->bk_reference }}</h6>--}}
<div class="row border border-1 shadow-sm rounded bg-light p-2 g-2 mt-3">
    <div class="col-md-6">
        <label for="payAmount" class="form-label">Paid Amount</label>
        <input type="number" class="form-control" name="pay_amount" id="payAmount" min="1000" step="0.01" placeholder="Enter amount" autofocus required>
    </div>
    <div class="col-md-6 mb-2">
        <label for="payReceipt" class="form-label">Payment Receipt</label>
        <input type="file" class="form-control" name="payment_receipt" id="payReceipt" accept=".pdf, .png, .jpg, jpeg" required>
    </div>
</div>
