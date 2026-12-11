<div class="alert alert-outline-danger shadow-sm border border-1 border-danger alert-dismissible fade show py-2">
    <div class="d-flex align-items-center">
        <div class="font-35 text-danger"><i class='bx bx-tag-alt'></i>
        </div>
        <div class="ms-3">
            <h6 class="mb-0 text-danger">Important!</h6>
            <div>Before attempting this action, please make sure that you have confirmed the submitted payment. Enter the exact paid amount as on the attached receipt, any misleading will also affect the <b>Schedule Payment Allocation System</b></div>
        </div>
    </div>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
<div class="row p-1 border border-1 shadow-sm rounded bg-light g-2 mt-3">
    <input type="hidden" name="payment" value="{{ $payment->id }}" readonly>
    <div class="col-md-6">
        <label for="paidAmount" class="form-label">Paid Amount</label>
        <input type="number" class="form-control" name="paid_amount" id="paidAmount" value="{{ @$payment->amount }}" placeholder="Paid amount" min="1000" step="0.01" required>
    </div>
    <div class="col-md-6 mb-3">
        <label for="payAccount" class="form-label">Payment Account</label>
        <select name="pay_account" class="form-control" id="payAccount" required>
            <option value="" selected>-- select option --</option>
            @if($accounts->count())
                @foreach($accounts as $account)
                    <option value="{{ $account->id }}">{{ strtoupper($account->merchant_name) ?: 'GENENTER' }} {{ $account->account_number ? ' ('.$account->account_number.')': '(CASH)' }}</option>
                @endforeach
            @endif
        </select>
    </div>
</div>
