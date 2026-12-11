<div class="alert alert-light border d-flex gap-4">
    <div>Plot Label : <strong>{{ $plot->plot_code }}</strong></div>
</div>
<input type="hidden" name="plot" value="{{ $plot->id }}" readonly>
<div class="row g-3 p-1 rounded shadow-sm border border-1 mt-1 bg-light">
    <div class="col-md-6">
        <label for="east" class="form-label">From East</label>
        <input type="text" class="form-control" name="east" id="east" placeholder="From east" required>
    </div>
    <div class="col-md-6">
        <label for="west" class="form-label">From West</label>
        <input type="text" class="form-control" name="west" id="west" placeholder="From west" required>
    </div>
    <div class="col-md-6">
        <label for="north" class="form-label">From North</label>
        <input type="text" class="form-control" name="north" id="north" placeholder="From north" required>
    </div>
    <div class="col-md-6">
        <label for="south" class="form-label">From South</label>
        <input type="text" class="form-control" name="south" id="south" placeholder="From south" required>
    </div>
</div>
