<div class="table-responsive">
    <table class="table table-sm table-bordered">
        <tbody>
        <tr class="border-b">
            <th>Initial Payment Percent (%) (1 - 100) <a href="javascript:;" class="ms-lg-5 btn btn-sm btn-outline-info" data-bs-toggle="popover" title="Initial Payment Percent" data-bs-content="Enter how much (%) of the plot cost should be paid first; the rest installments are shared equally."><i class="bx bx-question-mark"></i></a></th>
            <td>
                <input type="number" name="initial_pay_percent"
                       value="{{ $settings->initial_pay_percent ?? 0 }}"
                       min="1"
                       max="100"
                       step="0.01"
                       class="form-control" required />
            </td>
        </tr>
        <tr class="border-b">
            <th>Initial Payment Period (days) (1 - any)</th>
            <td>
                <input type="number" name="initial_pay_period"
                       value="{{ $settings->initial_pay_period ?? 1 }}"
                       min="1"
                       class="form-control" required />
            </td>
        </tr>
        <tr class="border-b">
            <th>Initial Payment Grace Period (days) (0 - any)</th>
            <td>
                <input type="number" name="initial_pay_grace_period"
                       value="{{ $settings->initial_pay_grace_period ?? 0 }}"
                       min="0"
                       class="form-control" />
            </td>
        </tr>
        <tr class="border-b">
            <th>Installments Period (months)</th>
            <td>
                <input type="number" name="installment_period"
                       value="{{ $settings->installment_period ?? 12 }}"
                       min="1"
                       class="form-control" required />
            </td>
        </tr>
        <tr class="border-b">
            <th>Installments Grace Period (days)</th>
            <td>
                <input type="number" name="installment_grace_period"
                       value="{{ $settings->installment_grace_period ?? 0 }}"
                       min="0"
                       class="form-control" />
            </td>
        </tr>
        </tbody>
    </table>

    @canPerm('payment-schedule.update|payment-schedule.create')
    <button type="submit" class="btn btn-success mt-2 px-4 py-2 rounded">
        <i class="bx bx-save"></i> Save Settings
    </button>
    @endcanPerm
</div>

<script>
    $(document).ready(function () {
        $('[data-bs-toggle="popover"]').popover();
        $('[data-bs-toggle="tooltip"]').tooltip();
    })
</script>
