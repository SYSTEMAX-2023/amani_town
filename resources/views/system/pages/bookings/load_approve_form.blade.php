<div class="alert alert-outline-danger shadow-sm border border-1 border-danger alert-dismissible fade show py-2">
    <div class="d-flex align-items-center">
        <div class="font-35 text-danger"><i class='bx bx-tag-alt'></i>
        </div>
        <div class="ms-3">
            <h6 class="mb-0 text-danger">Important!</h6>
            <div>Before attempting approval, please make sure that you have confirmed the submitted application fee payment. Enter the exact paid amount as on the attached receipt</div>
        </div>
    </div>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>

<div class="row p-1 border border-1 shadow-sm rounded bg-light g-2 mt-3 mb-3">
    <input type="hidden" name="booking" value="{{ $booking->id }}" readonly>
    <div class="col-md-6">
        <label for="paidAmount" class="form-label">Application fee paid amount</label>
        <input type="number" class="form-control" name="paid_amount" id="paidAmount" placeholder="Application fee amount" min="{{ optional($appFee)->amount }}" step="0.01" required>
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

<div class="row p-1 border border-1 shadow-sm rounded bg-light g-2 mt-3 mb-3">
    <div class="col-md-3">
        <label for="bookingCost" class="form-label">Plot Cost</label>
        <input type="text" class="form-control" name="total_cost" id="bookingCost" value="{{ number_format($booking->total_cost ?? $priceStructure->sqm_price * $booking->bookingPlot->size_sqm, 2) }}" readonly>
    </div>
    <div class="col-md-9">
        <label for="costWords" class="form-label">Plot cost in words <code>[Swahili words to be displayed on contract]</code></label>
        <input type="text" class="form-control" name="total_cost_words" id="costWords" placeholder="Cost in words" required>
    </div>
</div>
