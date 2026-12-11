<div class="row p-1 border border-1 shadow-sm rounded bg-light g-2 mt-3 mb-3">
    <input type="hidden" name="booking" value="{{ $booking->id }}" readonly>
    <div class="col-md-3">
        <label for="bookingCost" class="form-label">Plot Cost</label>
        <input type="text" class="form-control" name="total_cost" id="bookingCost" value="{{ number_format($booking->total_cost ?? $booking->schedules->sum('amount'), 2) }}" readonly>
    </div>
    <div class="col-md-9">
        <label for="costWords" class="form-label">Cost in words <code>[Swahili words to be displayed on contract]</code></label>
        <input type="text" class="form-control" name="total_cost_words" id="costWords" value="{{ $booking->total_cost_words }}" placeholder="Cost in words" required>
    </div>
</div>
