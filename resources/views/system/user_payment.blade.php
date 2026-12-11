@include('system.header')
<br><br><br><br><br><br>
<div class="row">
    <div class="col-md-1"></div>
    <div class="col-md-10">
        <div class="card radius-15">
            <div class="card-body">
                <div class="card-title">
                    <h4 class="mb-0">Welcome  {{ @$user->fname }} {{ @$user->lname }}
                        <a href="{{ route('plots') }}" class="btn btn-sm btn-outline-success bx-pull-right text-uppercase">Book Plots</a>
                    </h4>
                </div>
                <hr/>
                <div class="row">
                    <div class="col-3">
                        @php echo userNav('payment') @endphp
                    </div>
                    <div class="col-9">
                        <div class="tab-content" id="v-pills-tabContent">
                            <div class="tab-pane fade show active" id="v-pills-home" role="tabpanel"
                                 aria-labelledby="v-pills-home-tab">
                                <div class="table-responsive">
                                    <table id="example" class="table table-striped table-bordered" style="width:100%">
                                        <thead>
                                        <tr>
                                            <th>SN</th>
                                            <th>Booking Ref</th>
                                            <th>Plot Label</th>
                                            <th>Plot Size (Sq.M)</th>
                                            <th>Schedule Amount</th>
                                            <th>Amount Paid</th>
                                            <th>Balance</th>
                                            <th>Payment History</th>
                                            <th>Payment Schedules</th>
                                            <th>Actions</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @if($bookings->count())
                                            @foreach ($bookings as $key => $data)
                                                @php
                                                    $dueAmount = $data->schedules->sum('amount');
                                                    $paidAmount = $data->schedules->sum('amount_paid');
                                                    $balance = $dueAmount - $paidAmount;
                                                    //$discountedPayable = round($data->discountedPayable(), 2);
                                                    $finalPayable = round($data->finalPayable(), 2);
                                                @endphp
                                                <tr>
                                                    <td>{{ $key + 1 }}</td>
                                                    <td>{{ $data->bk_reference }}</td>
                                                    <td>{{ @$data->bookingPlot->plot_code }}</td>
                                                    <td>{{ @$data->bookingPlot->size_sqm }}</td>
                                                    <td>{{ number_format($dueAmount, 2) }}</td>
                                                    <td>{{ number_format($paidAmount, 2) }}</td>
                                                    <td>{{ number_format($balance, 2) }}</td>
                                                    <td>
                                                        @if($data->bookingPayments->count())
                                                            <a href="javascript:;" class="btn btn-sm btn-light-success radius-30" data-bs-toggle="modal" data-bs-target="#paymentsModal" data-bs-id="{{ $data->id }}">View</a>
                                                        @else
                                                            N/A
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <a href="javascript:;" class="btn btn-sm btn-light-success radius-30"  data-bs-toggle="modal" data-bs-target="#paymentSchedules" data-bs-id="{{ $data->id }}">View</a>
                                                        <a href="{{ route('payment.schedule.download', ['bookingId' => $data->id, 'download' => 'pdf']) }}"
                                                           class="btn btn-sm btn-primary radius-30">
                                                            <i class="bx bx-download"></i>
                                                        </a>
                                                    </td>
                                                    <td>
                                                        @if($finalPayable > 0)
                                                        <a href="javascript:;" class="btn btn-sm btn-light-success"  data-bs-toggle="modal" data-bs-target="#addPayment" data-bs-id="{{ $data->id }}">Add Payment</a>
                                                        @endif

                                                        @if($finalPayable <= 0)
                                                            <a href="{{ route('contract.download', ['id' => $data->id, 'download' => 'pdf']) }}" class="btn btn-sm btn-light-success">Download Contract</a>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        @endif
                                        </tbody>
                                        <tfoot>

                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="addPayment" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog  modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Add Payment</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="addPaymentForm" method="post">
                @csrf
                <div class="modal-body">

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit " class="btn btn-warning submitBtn">
                        <div id="loaderIcon" class="spinner-border spinner-border-sm" role="status" style="display: none">
                            <span class="visually-hidden">Loading...</span>
                        </div> Submit
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="paymentSchedules" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog  modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Payment Schedules</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="paymentsModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog  modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Payment History</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<br><br><br><br><br><br><br>
@include('website.footer')
<script>
    $('#paymentSchedules').on('show.bs.modal', function (e) {
        let modal = $(this)
        modal.find('.modal-body').html(loadingUI());
        let button = $(e.relatedTarget);
        let id = button.data('bs-id');
        //alert(id); return
        modal.find('.modal-body').load(`/booking/${id}/schedules`);
    })

    $('#paymentsModal').on('show.bs.modal', function (e) {
        let modal = $(this)
        modal.find('.modal-body').html(loadingUI());
        let button = $(e.relatedTarget);
        let id = button.data('bs-id');
        //alert(id); return
        modal.find('.modal-body').load(`/booking/${id}/payments`);
    })

    $('#addPayment').on('show.bs.modal', function (e) {
        let modal = $(this)
        modal.find('.modal-body').html(loadingUI());
        let button = $(e.relatedTarget);
        let id = button.data('bs-id');
        //alert(id); return
        modal.find('.modal-body').load(`/booking/${id}/show-payment-form`);
    })

    $('#addPaymentForm').on('submit', function (e) {
        e.preventDefault();
        let formData = new FormData(this);
        $('#addPayment').block({ message : loadingUI() })
        $.ajax({
            url: '/payment/store',
            type: 'POST',
            dataType: 'json',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            processData: false,
            contentType: false,
            data: formData,
            success: function (response) {
                notifySuccess(response.message)
                setTimeout(()=>{
                    window.location.reload()
                }, 1000)
            },
            error: function (xhr) {
                notifyError(xhr.responseJSON?.message)
            },
            complete: function () {
                $('#addPayment').unblock()
            }
        });
    });
</script>
