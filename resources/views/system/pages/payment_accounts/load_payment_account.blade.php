<div class="row g-2">
    <input type="hidden" name="account" value="{{ $account->id }}" readonly>
    <div class="col-md-12">
        <label for="merchantName" class="form-label">Merchant Name</label>
        <input type="text" class="form-control" name="merchant_name" value="{{ $account->merchant_name }}" id="merchantName" placeholder="Eg. CRDB, NMB, MPESA, MIXX BY YAS">
    </div>
    <div class="col-md-12">
        <label for="accountName" class="form-label">Account Name</label>
        <input type="text" class="form-control" name="account_name" value="{{ $account->account_name }}" id="accountName" placeholder="Account name" required>
    </div>
    <div class="col-md-12">
        <label for="accountNumber" class="form-label">Account Number</label>
        <input type="text" class="form-control" name="account_number" value="{{ $account->account_number }}" id="accountNumber" placeholder="Account number">
    </div>
{{--    <div class="col-md-12">--}}
{{--        <label for="swiftCode" class="form-label">Swift Code</label>--}}
{{--        <input type="text" class="form-control" name="swift_code" value="{{ $account->swift_code }}" id="swiftCode" placeholder="Swift code" required>--}}
{{--    </div>--}}
</div>
