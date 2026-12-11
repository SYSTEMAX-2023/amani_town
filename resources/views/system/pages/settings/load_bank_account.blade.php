<div class="row g-2">
    <input type="hidden" name="account" value="{{ $account->id }}" readonly>
    <div class="col-md-12">
        <label for="accountName" class="form-label">Account Name</label>
        <input type="text" class="form-control" name="account_name" value="{{ $account->account_name }}" id="accountName" placeholder="Account name" required>
    </div>
    <div class="col-md-12">
        <label for="accountNumber" class="form-label">Account Number</label>
        <input type="text" class="form-control" name="account_number" value="{{ $account->account_number }}" id="accountNumber" placeholder="Account number" required>
    </div>
    <div class="col-md-12">
        <label for="swiftCode" class="form-label">Swift Code</label>
        <input type="text" class="form-control" name="swift_code" value="{{ $account->swift_code }}" id="swiftCode" placeholder="Swift code" required>
    </div>
    <div class="col-md-12">
        <label for="bankName" class="form-label">Bank Name</label>
        <input type="text" class="form-control" name="bank_name" value="{{ $account->bank_name }}" id="bankName" placeholder="Bank name" required>
    </div>
</div>
