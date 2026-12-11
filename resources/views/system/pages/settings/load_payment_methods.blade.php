<div class="row g-3">
    <input type="hidden" name="method_id" value="{{ $method->id }}" readonly>
    <div class="col-md-12">
        <label for="methodName" class="form-label">Method Name</label>
        <input type="text" class="form-control" name="name" id="methodName" value="{{ optional($method)->name }}" placeholder="eg, Cash, Bank, Mpesa ..." required>
    </div>
</div>
