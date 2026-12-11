<div class="alert alert-light border d-flex gap-4">
    <div>Plot Label : <strong>{{ $plot->plot_code }}</strong></div>
    <div>Use : <strong>{{ $plot->land_use }}</strong></div>
    <div>Area : <strong>{{ $plot->plotArea->name }}</strong></div>
</div>
<input type="hidden" name="plot" value="{{ $plot->id }}" readonly>
<div class="row g-3 p-1 rounded shadow-sm border border-1 mt-1 bg-light">
    <span class="badge p-1 rounded bg-secondary text-uppercase">Area Size && Plot Number</span>
    <div class="col-md-6">
        <label for="area" class="form-label">Area Size (sqm)</label>
        <input type="number" class="form-control" name="area" id="area" value="{{ $plot?->size_sqm }}" placeholder="Enter area size" min="1" step="0.01" required>
    </div>
    <div class="col-md-6">
        <label for="plot_no" class="form-label">Plot Number</label>
        <input type="number" class="form-control" name="plot_no" id="plot_no" value="{{ $plot?->plot_no }}" placeholder="Enter plot number" min="1" required>
    </div>
</div>
<div class="row g-3 p-1 rounded shadow-sm border border-1 mt-1 bg-light">
    <span class="badge p-1 rounded bg-secondary text-uppercase">Plot Boundaries</span>
    <div class="col-md-6">
        <label for="boundary_east" class="form-label">From East</label>
        <input type="text" class="form-control" name="boundary_east" id="boundary_east" value="{{ $plot?->boundary_east }}" placeholder="From east">
    </div>
    <div class="col-md-6">
        <label for="boundary_west" class="form-label">From West</label>
        <input type="text" class="form-control" name="boundary_west" id="boundary_west" value="{{ $plot?->boundary_west }}" placeholder="From west">
    </div>
    <div class="col-md-6">
        <label for="boundary_north" class="form-label">From North</label>
        <input type="text" class="form-control" name="boundary_north" id="boundary_north" value="{{ $plot?->boundary_north }}" placeholder="From north">
    </div>
    <div class="col-md-6">
        <label for="boundary_south" class="form-label">From South</label>
        <input type="text" class="form-control" name="boundary_south" id="boundary_south" value="{{ $plot?->boundary_south }}" placeholder="From south">
    </div>
</div>

<div class="row g-3 p-1 mt-3 rounded shadow-sm border border-1 mt-1 bg-light">
    <span class="badge p-1 rounded bg-secondary text-uppercase">Plot Sizes</span>
    <div class="col-md-6">
        <label for="size_east" class="form-label">Size East</label>
        <input type="text" class="form-control" name="size_east" id="size_east" value="{{ $plot?->size_east }}" placeholder="Size east">
    </div>
    <div class="col-md-6">
        <label for="size_west" class="form-label">Size West</label>
        <input type="text" class="form-control" name="size_west" id="size_west" value="{{ $plot?->size_west }}" placeholder="Size west">
    </div>
    <div class="col-md-6">
        <label for="size_north" class="form-label">Size North</label>
        <input type="text" class="form-control" name="size_north" id="size_north" value="{{ $plot?->size_north }}" placeholder="Size north">
    </div>
    <div class="col-md-6">
        <label for="size_south" class="form-label">Size South</label>
        <input type="text" class="form-control" name="size_south" id="size_south" value="{{ $plot?->size_south }}" placeholder="Size south">
    </div>
</div>

<div class="row g-3 p-1 mt-3 rounded shadow-sm border border-1 mt-1 bg-light">
    <div class="col-md-6">
        <label for="for_sale" class="form-label">For Sale?</label>
        <select class="form-control" name="for_sale" id="for_sale" required>
            <option {{ $plot->for_sale ? 'selected':'' }} value="1">Yes</option>
            <option {{ !$plot->for_sale ? 'selected':'' }} value="0">No</option>
        </select>
    </div>
    <div class="col-md-6">
        <label for="show_on_map" class="form-label">Show On Map?</label>
        <select class="form-control" name="show_on_map" id="show_on_map" required>
            <option {{ $plot->show_on_map ? 'selected':'' }} value="1">Yes</option>
            <option {{ !$plot->show_on_map ? 'selected':'' }} value="0">No</option>
        </select>
    </div>
</div>
