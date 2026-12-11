<div class="row g-3">
    <input type="hidden" name="payment_id" value="{{ $payment }}" readonly>
    <div class="col-md-12">
        <label for="rejectReason" class="form-label">Reject Reason</label>
        <input type="text" class="form-control" name="reject_reason" id="rejectReason" placeholder="Enter rejection reason" required>
    </div>
</div>
