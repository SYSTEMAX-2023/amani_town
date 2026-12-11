@include('system.pages.staff_header')
<style>
    /* Set the size of the map */
    #map {
        height: 100%;
        width: 100%;
    }
</style>
<div class="page-wrapper">
    <!--page-content-wrapper-->
    <div class="page-content-wrapper">
        <div class="page-content">
            <!--breadcrumb-->
            <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
                <div class="breadcrumb-title pe-3">Payments</div>
                <div class="ps-3">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 p-0">
                            <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-cog"></i></a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page"> List </li>
                        </ol>
                    </nav>
                </div>
            </div>
            <!--end breadcrumb-->

            <div class="card">
                <div class="card-header">
                    <h6>
                        Payment List
                        {{--                        <a href="javascript:;" class="btn btn-sm btn-success bx-pull-right" data-bs-toggle="modal" data-bs-target="#addBankAccount">--}}
                        {{--                            <i class="bx bx-plus"></i> Add New--}}
                        {{--                        </a>--}}
                    </h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="example" class="table table-striped table-bordered" style="width:100%">
                            <thead>
                            <tr>
                                <th>SN</th>
                                <th>Date</th>
                                <th>Payment Ref</th>
                                <th>Booking Ref</th>
                                <th>Amount</th>
                                <th>Customer</th>
                                <th>Plot Label</th>
                                <th>Payment Status</th>
                                <th>Description</th>
                                <th>Receipt</th>
                                <th>Allocations</th>
                                <th>Actions</th>
                            </tr>
                            </thead>
                            <tbody>
                            @if($payments->count())
                                @foreach ($payments as $key => $data)
                                    <tr>
                                        <td>{{ $key + 1 }}</td>
                                        <td>{{ date('M-d-Y', strtotime($data->created_at)) }}</td>
                                        <td>{{ @$data->reference }}</td>
                                        <td>{{ @$data->booking->bk_reference }}</td>
                                        <td>{{ number_format($data->amount, 2) }}</td>
                                        <td>
                                            <a href="{{ $data->customer->id ? route('customer-profile', base64_encode($data->customer->id)) : 'javascript:;' }}">
                                                {{ $data->customer->fname }} {{ $data->customer->lname }}
                                            </a>
                                        </td>
                                        <td>{{ @$data->plot->plot_code }}</td>
                                        <td>
                                            @if($data->status === 'approved')
                                                <span class="badge p-1 bg-success rounded">{{ strtoupper(@$data->status) }}</span>
                                            @endif
                                            @if($data->status === 'pending')
                                                <span class="badge p-1 bg-warning rounded">{{ strtoupper(@$data->status) }}</span>
                                            @endif
                                            @if($data->status === 'rejected')
                                                <span class="badge p-1 bg-danger rounded">{{ strtoupper(@$data->status) }}</span>
                                            @endif
                                        </td>
                                        <td>{{ $data->description ?: 'N/A' }}</td>
                                        <td>
                                            @if($data->attachment)
                                                <a href="{{ asset('storage/'.$data->attachment) }}" class="border border-1 rounded p-1" download>Receipt</a>
                                            @endif
                                        </td>
                                        <td>
                                            @if($data->status === 'approved')
                                                <a class="dropdown-item" href="javascript:;" data-bs-toggle="modal" data-bs-target="#paymentAllocations" data-bs-id="{{ $data->id }}"><i class="bx bx-show"> </i> View</a>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <div class="dropdown options ms-auto">
                                                <div class="dropdown-toggle dropdown-toggle-nocaret" data-bs-toggle="dropdown">
                                                    <a href="javascript:;" class="btn btn-sm"><i class='bx bx-list-check'></i></a>
                                                </div>
                                                <ul class="dropdown-menu">
                                                    @if($data->status === 'approved')
                                                        <li><a class="dropdown-item" href="javascript:;" data-bs-toggle="modal" data-bs-target="#paymentAllocations" data-bs-id="{{ $data->id }}"><i class="bx bx-show"> </i> Allocations</a></li>
                                                        <li><a class="dropdown-item" href="javascript:;" data-bs-toggle="modal" data-bs-target="#paymentSchedules" data-bs-id="{{ $data->booking_id }}"><i class="bx bx-show"> </i> Schedules</a></li>
                                                    @endif
                                                    @if($data->status === 'pending')
                                                        @canPerm('payments.approve')
                                                        <li><a class="dropdown-item" href="javascript:;" data-bs-toggle="modal" data-bs-target="#approvePayment" data-bs-id="{{ $data->id }}"><i class="bx bx-check-circle"> </i> Approve</a></li>
                                                        @endcanPerm
                                                        @canPerm('payments.reject')
                                                        <li><a class="dropdown-item" href="javascript:;" data-bs-toggle="modal" data-bs-target="#rejectPayment" data-bs-id="{{ $data->id }}"><i class="bx bx-x"> </i> Reject</a></li>
                                                        @endcanPerm
                                                    @endif
                                                </ul>
                                            </div>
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
            <!--end page-content-wrapper-->

            <div class="modal fade" id="approvePayment" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog  modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Approve Payment</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form id="approvePaymentForm" method="post">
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
            <div class="modal fade" id="rejectPayment" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog  modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Reject Payment</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form id="rejectPaymentForm" method="post">
                            @csrf
                            <div class="modal-body">

                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                <button type="submit " class="btn btn-warning editBtn">
                                    <div id="editLoader" class="spinner-border spinner-border-sm" role="status" style="display: none">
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
            <div class="modal fade" id="paymentAllocations" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog  modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Payment Allocations</h5>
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
            @section('scripts')
                <script>
                    $('#rejectPayment').on('show.bs.modal', function (e) {
                        let modal = $(this)
                        modal.find('.modal-body').html(loadingUI());
                        let button = $(e.relatedTarget);
                        let id = button.data('bs-id');
                        //alert(id); return
                        modal.find('.modal-body').load(`/payment/${id}/load`);
                    })
                    $('#approvePayment').on('show.bs.modal', function (e) {
                        let modal = $(this)
                        modal.find('.modal-body').html(loadingUI());
                        let button = $(e.relatedTarget);
                        let id = button.data('bs-id');
                        //alert(id); return
                        modal.find('.modal-body').load(`/payment/${id}/show-approve-form`);
                    })
                    $('#paymentSchedules').on('show.bs.modal', function (e) {
                        let modal = $(this)
                        modal.find('.modal-body').html(loadingUI());
                        let button = $(e.relatedTarget);
                        let id = button.data('bs-id');
                        //alert(id); return
                        modal.find('.modal-body').load(`/booking/${id}/schedules`);
                    })
                    $('#paymentAllocations').on('show.bs.modal', function (e) {
                        let modal = $(this)
                        modal.find('.modal-body').html(loadingUI());
                        let button = $(e.relatedTarget);
                        let id = button.data('bs-id');
                        //alert(id); return
                        modal.find('.modal-body').load(`/payment/${id}/allocations`);
                    })

                    $('#rejectPaymentForm').submit(function (e) {
                        e.preventDefault()
                        const form = $(this);
                        let formData = form.serialize();
                        let modal = $('#rejectPayment')
                        //alert(formData); return
                        modal.block({ message : loadingUI() })
                        $.ajax({
                            url : '/payment/reject',
                            type : 'POST',
                            dataType : 'json',
                            data: formData,
                            success : function (response) {
                                if(response.status === 'success'){
                                    notifySuccess(response.message)
                                    window.location.reload();
                                }
                            },
                            error: function (hxr) {
                                notifyError(hxr.responseJSON?.message)
                            },
                            complete:function () {
                                modal.unblock();
                            }
                        })
                    })

                    $('#approvePaymentForm').submit(function (e) {
                        e.preventDefault()
                        const form = $(this);
                        let formData = form.serialize();
                        let modal = $('#approvePayment')
                        //alert(formData); return

                        modal.block({ message : loadingUI() })
                        $.ajax({
                            url : '/payment/approve',
                            type : 'POST',
                            dataType : 'json',
                            data: formData,
                            success : function (response) {
                                if(response.status === 'success'){
                                    notifySuccess(response.message)
                                    window.location.reload();
                                }
                            },
                            error: function (hxr) {
                                notifyError(hxr.responseJSON?.message)
                            },
                            complete:function () {
                                modal.unblock();
                            }
                        })
                    })
                </script>
@endsection
@include('system.pages.all_footer')
