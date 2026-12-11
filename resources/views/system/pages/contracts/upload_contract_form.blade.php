<div class="row g-2">
    <input type="hidden" name="booking" value="{{ $bookingId }}" readonly>
    <div class="col-md-12">
        <label for="attachment" class="form-label">Select Attachment (.pdf)</label>
        <input type="file" class="form-control" name="attachment" id="attachment" accept=".pdf" required>
    </div>
</div>
