<div class="row g-2">
    <input type="hidden" name="module_id" id="editingModuleId" value="{{ $module->id }}" readonly>
    <div class="col-4 mb-3">
        <label for="name" class="form-label">Module Name <code>**</code></label>
        <input name="name" type="text" value="{{ $module?->name }}" id="name" class="form-control" required>
    </div>
    <div class="col-4 mb-3">
        <label for="slug" class="form-label">Slug <code>**</code></label>
        <input name="slug" type="text" value="{{ $module?->slug }}" id="slug" class="form-control" required>
    </div>
    <div class="col-4 mb-3">
        <label for="sort_order" class="form-label">Sort Order</label>
        <input name="sort_order" type="number" id="sort_order" min="0" value="{{ $module->sort_order }}" class="form-control" required>
    </div>
</div>
