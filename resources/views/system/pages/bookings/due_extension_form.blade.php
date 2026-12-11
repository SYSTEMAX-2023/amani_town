<div class="row g-3 p-1 rounded shadow-sm border border-1 mt-1 bg-light">
    <input type="hidden" name="bookingId" value="{{ $booking->id }}" readonly>
    <div class="col-md-6 mb-3">
        <label for="from_date" class="form-label">Start At</label>
        <input type="date" class="form-control" name="from_date" id="from_date" value="{{ now()->toDateString() }}" min="{{ now()->toDateString() }}" required>
    </div>
    <div class="col-md-6 mb-3">
        <label for="duration" class="form-label">Duration (days)</label>
        <input type="number" class="form-control" name="duration" id="duration" placeholder="Enter days" min="1" required>
    </div>
</div>
