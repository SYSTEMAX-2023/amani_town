<div class="row g-2">
    <input type="hidden" name="submodule_id" id="editingSubmoduleId" value="{{ $submodule->id }}" readonly>
    <div class="col-4 mb-3">
        <label for="name" class="form-label">Submodule Name <code>**</code></label>
        <input name="name" type="text" id="name" value="{{ $submodule?->name }}" class="form-control" required>
    </div>
    <div class="col-4 mb-3">
        <label for="slug" class="form-label">Slug <code>**</code></label>
        <input name="slug" type="text" id="slug" value="{{ $submodule?->slug }}" class="form-control" required>
    </div>
    <div class="col-4 mb-3">
        <label for="sort_order" class="form-label">Sort Order</label>
        <input name="sort_order" type="number" id="sort_order" min="0" value="{{ $submodule?->sort_order }}" class="form-control" required>
    </div>
    <div class="col-12 mb-3">
        <label for="module_id" class="form-label">Module</label>
        <select name="module_id" class="form-control single-select" id="module_id">
            <option value="">--Select Module--</option>
            @if($modules->count())
                @foreach($modules as $module)
                    <option value="{{ $module->id }}" @selected($submodule->module_id === $module->id)>{{ $module->name }}</option>
                @endforeach
            @endif
        </select>
    </div>
</div>
