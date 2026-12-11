<div class="row g-2">
    <input type="hidden" name="witness" value="{{ $witness->id }}" readonly>
    <div class="col-md-6">
        <label for="witnessName" class="form-label">Full Name</label>
        <input type="text" class="form-control" name="name"  value="{{ $witness->name }}" id="witnessName" placeholder="Enter full name" required>
    </div>
    <div class="col-md-6">
        <label for="witnessTitle" class="form-label">Title</label>
        <input type="text" class="form-control" name="title" value="{{ $witness->title }}" id="witnessTitle" placeholder="Enter title" required>
    </div>
    <div class="col-md-6">
        <label for="witnessPhone" class="form-label">Phone</label>
        <input type="tel" class="form-control" name="phone" value="{{ $witness->phone }}" id="witnessPhone" placeholder="Enter phone" required>
    </div>
    <div class="col-md-6">
        <label for="witnessAddress" class="form-label">Address</label>
        <input type="text" class="form-control" name="address" value="{{ $witness->address }}" id="witnessAddress" placeholder="Enter address" required>
    </div>
    <div class="col-md-6">
        <label for="witnessWard" class="form-label">Ward</label>
        <input type="text" class="form-control" name="ward" value="{{ $witness->ward }}" id="witnessWard" placeholder="Enter ward" required>
    </div>
    <div class="col-md-6">
        <label for="witnessDistrict" class="form-label">District</label>
        <input type="text" class="form-control" name="district" value="{{ $witness->district }}" id="witnessDistrict" placeholder="Enter district" required>
    </div>
    <div class="col-md-6">
        <label for="witnessRegion" class="form-label">Region</label>
        <input type="text" class="form-control" name="region" value="{{ $witness->region }}" id="witnessRegion" placeholder="Enter region" required>
    </div>
    <div class="col-md-6">
        <label for="editWitnessCategory" class="form-label">Category</label>
        <select type="text" class="form-control" name="category" id="editWitnessCategory" required>
            <option value="">-- select option --</option>
            <option {{ $witness->category === 'gov' ? 'selected':'' }} value="gov">Government Side</option>
            <option {{ $witness->category === 'local' ? 'selected':'' }} value="local">Land Owner Side</option>
        </select>
    </div>
    <div class="col-md-6">
        <label for="showOnContract" class="form-label">Show on contract?</label>
        <select type="text" class="form-control" name="show_on_contract" id="showOnContract" required>
            <option value="">-- select option --</option>
            <option {{ $witness->show_on_contract ? 'selected':'' }} value="1">Yes</option>
            <option {{ !$witness->show_on_contract ? 'selected':'' }} value="0">No</option>
        </select>
    </div>
    <div class="col-md-6 edit_area_div" style="display: {{ $witness->category === 'gov' ? 'block':'none' }}">
        <label for="plotArea" class="form-label">Assign Area</label>
        <select type="text" class="form-control edit_plot_area" name="area" id="plotArea">
            <option value="">-- select option --</option>
            @if($areas->count())
                @foreach($areas as $area)
                    <option {{ $area->id === $witness->area_id ? 'selected':'' }} value="{{ $area->id }}">{{ $area->name.', '.$area->address }}</option>
                @endforeach
            @endif
        </select>
    </div>
</div>
