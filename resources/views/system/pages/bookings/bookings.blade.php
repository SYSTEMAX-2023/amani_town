@include('system.pages.staff_header')
<div class="page-wrapper">
    <!--page-content-wrapper-->
    <div class="page-content-wrapper">
        <div class="page-content">
            <!--breadcrumb-->
            <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
                <div class="breadcrumb-title pe-3">Bookings</div>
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
                        Booking List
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
                                <th>Booking Ref</th>
                                <th>Customer</th>
                                <th>Plot Label</th>
                                <th>Plot Size (Sq.M)</th>
                                <th>Price [TZS]</th>
                                <th>Booking Status</th>
                                <th>Description</th>
                                <th>Application Fee</th>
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
                                    $totalDiscount = $data->totalDiscount();
                                    $balance = $dueAmount - $paidAmount;
                                    //$finalBalance = $balance - $totalDiscount
                                    $finalBalance = $data->finalPayable();
                                    @endphp
                                    <tr>
                                        <td>{{ $key + 1 }}</td>
                                        <td>{{ date('M d, Y', strtotime($data->created_at)) }}</td>
                                        <td>{{ $data->bk_reference }}</td>
                                        <td>
                                            <a href="{{ $data->bookingUser->id ? route('customer-profile', base64_encode($data->bookingUser->id)) : 'javascript:;' }}">
                                                {{ $data->bookingUser->fname }} {{ $data->bookingUser->lname }}
                                            </a>
                                        </td>
                                        <td>{{ @$data->bookingPlot->plot_code }}</td>
                                        <td>{{ number_format(@$data->bookingPlot->size_sqm, 2) }}</td>
                                        <td>{{ number_format($data->total_cost ?? $dueAmount, 2) }}</td>
                                        <td>
                                            @if($data->status === 'approved')
                                                <a href="javascript:;" class="btn btn-sm btn-light-success btn-block radius-30">{{ strtoupper(@$data->status) }}</a>
                                            @endif
                                            @if($data->status === 'reserved')
                                                <a href="javascript:;" class="btn btn-sm btn-light-primary btn-block radius-30">{{ strtoupper(@$data->status) }}</a>
                                            @endif
                                            @if($data->status === 'pending')
                                                <a href="javascript:;" class="btn btn-sm btn-light-warning btn-block radius-30">{{ strtoupper(@$data->status) }}</a>
                                            @endif
                                            @if($data->status === 'rejected')
                                                <a href="javascript:;" class="btn btn-sm btn-light-danger btn-block radius-30">{{ strtoupper(@$data->status) }}</a>
                                            @endif
                                        </td>
                                        <td>{{ $data->reject_reason ?: 'N/A' }}</td>
                                        <td>
                                            @if($data->appFeePayments->count())
                                                @foreach($data->appFeePayments as $key => $attachment)
                                                    <a href="{{ asset('storage/'.$attachment->attachment) }}" class="border border-1 rounded p-1" download>Receipt{{ $key + 1 }}</a><br>
                                                @endforeach
                                            @endif
                                        </td>
                                        <td>
                                            @if($data->status === 'approved')
                                                <a href="javascript:;" class="btn btn-sm btn-light-success radius-30"  data-bs-toggle="modal" data-bs-target="#paymentSchedules" data-bs-id="{{ $data->id }}">View</a>
                                                <a href="{{ route('payment.schedule.download', ['bookingId' => $data->id, 'download' => 'pdf']) }}"
                                                   class="btn btn-sm btn-primary radius-30">
                                                    <i class="bx bx-download"></i>
                                                </a>
                                            @else
                                                N/A
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <div class="dropdown options ms-auto">
                                                <div class="dropdown-toggle dropdown-toggle-nocaret" data-bs-toggle="dropdown">
                                                    <a href="javascript:;" class="btn btn-sm"><i class='bx bx-list-check'></i></a>
                                                </div>
                                                <ul class="dropdown-menu">
                                                    @if($data->status === 'approved')
                                                       <li><a class="dropdown-item" href="javascript:;" data-bs-toggle="modal" data-bs-target="#paymentSchedules" data-bs-id="{{ $data->id }}"><i class="bx bx-show"> </i> View Schedule</a></li>
                                                    @canPerm('bookings.update')
                                                       <li><a class="dropdown-item" href="javascript:;" data-bs-toggle="modal" data-bs-target="#editCostWords" data-bs-id="{{ $data->id }}"><i class="bx bx-edit"> </i> Edit Cost Words</a></li>
                                                        @if($finalBalance > 0 && !$data->hasDueExtension())
                                                            <li><a class="dropdown-item" href="javascript:;" data-bs-toggle="modal" data-bs-target="#extendDue" data-bs-id="{{ $data->id }}"><i class="bx bx-calendar"> </i> Extend Due Date</a></li>
                                                        @endif
                                                        @if(!$data->settled)
                                                            <li><a class="dropdown-item" href="javascript:;" data-bs-toggle="modal" data-bs-target="#addCharge" data-bs-id="{{ $data->id }}"><i class="bx bx-plus"> </i> Add Extra Charges</a></li>
                                                        @endif
                                                    @endcanPerm
                                                        @if($finalBalance > 0)
                                                            @canPerm('payments.receive')
                                                            <li><a class="dropdown-item" href="javascript:;" data-bs-toggle="modal" data-bs-target="#receivePayment" data-bs-id="{{ $data->id }}"><i class="bx bx-money"> </i> Receive Payment</a></li>
                                                            @if(!$data->hasActiveDiscount() && !$data->settled)
                                                                <li><a class="dropdown-item" href="javascript:;" data-bs-toggle="modal" data-bs-target="#addDiscount" data-bs-id="{{ $data->id }}"><i class="bx bx-coin"> </i> Add Discount</a></li>
                                                            @endif
                                                            @if($data->hasActiveDiscount() && !$data->settled)
                                                                <li><a class="dropdown-item" href="javascript:;" data-bs-toggle="modal" data-bs-target="#editDiscount" data-bs-id="{{ $data->id }}"><i class="bx bx-edit"> </i> Edit Discount</a></li>
                                                                <li><a class="dropdown-item" href="javascript:;" onclick="removeDiscount('{{ $data->id }}')"><i class="bx bx-trash"> </i> Remove Discount</a></li>
                                                            @endif
                                                            @endcanPerm
                                                        @endif
                                                    @endif
                                                    @if($data->status === 'pending')
                                                      @canPerm('bookings.approve')
                                                       <li><a class="dropdown-item" href="javascript:;" data-bs-toggle="modal" data-bs-target="#approveBooking" data-bs-id="{{ $data->id }}"><i class="bx bx-check-circle"> </i> Approve</a></li>
                                                      @endcanPerm
                                                      @canPerm('bookings.reject')
                                                       <li><a class="dropdown-item" href="javascript:;" data-bs-toggle="modal" data-bs-target="#rejectBooking" data-bs-id="{{ $data->id }}"><i class="bx bx-x"> </i> Reject</a></li>
                                                      @endcanPerm
                                                    @endif
                                                </ul>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            @endif
                            </tbody>
                            <tfoot></tfoot>
                        </table>
                    </div>
                </div>
            </div>
            <!--end page-content-wrapper-->

            <div class="modal fade" id="editCostWords" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog  modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Edit Cost Words </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form id="editCostWordsForm" method="post">
                            @csrf
                            <div class="modal-body">

                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-warning submitBtn">
                                    <div id="loaderIcon" class="spinner-border spinner-border-sm" role="status" style="display: none">
                                        <span class="visually-hidden">Loading...</span>
                                    </div> Submit
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="modal fade" id="approveBooking" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog  modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Approve Booking </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form id="approveBookingForm" method="post">
                            @csrf
                            <div class="modal-body">

                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-warning submitBtn">
                                    <div id="loaderIcon" class="spinner-border spinner-border-sm" role="status" style="display: none">
                                        <span class="visually-hidden">Loading...</span>
                                    </div> Submit
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="modal fade" id="receivePayment" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog  modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Receive Payment </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form id="receivePaymentForm" method="post" enctype="multipart/form-data">
                            @csrf
                            <div class="modal-body">

                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-warning submitBtn">
                                    <div id="loaderIcon" class="spinner-border spinner-border-sm" role="status" style="display: none">
                                        <span class="visually-hidden">Loading...</span>
                                    </div> Submit
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="modal fade" id="addDiscount" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog  modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Add Discount</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form id="discountForm" method="post" enctype="multipart/form-data">
                            @csrf
                            <div class="modal-body">

                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-warning submitBtn">
                                    <div id="loaderIcon" class="spinner-border spinner-border-sm" role="status" style="display: none">
                                        <span class="visually-hidden">Loading...</span>
                                    </div> Submit
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="modal fade" id="addCharge" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog  modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Add Extra Charge</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form id="chargeForm" method="post" enctype="multipart/form-data">
                            @csrf
                            <div class="modal-body">

                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-warning submitBtn">
                                    <div id="loaderIcon" class="spinner-border spinner-border-sm" role="status" style="display: none">
                                        <span class="visually-hidden">Loading...</span>
                                    </div> Submit
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="modal fade" id="editDiscount" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog  modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Edit Discount</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form id="editDiscountForm" method="post" enctype="multipart/form-data">
                            @csrf
                            <div class="modal-body">

                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-warning submitBtn">
                                    <div id="loaderIcon" class="spinner-border spinner-border-sm" role="status" style="display: none">
                                        <span class="visually-hidden">Loading...</span>
                                    </div> Save
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="modal fade" id="extendDue" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog  modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Due Date Extension</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form id="extensionForm" method="post" enctype="multipart/form-data">
                            @csrf
                            <div class="modal-body">

                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-warning submitBtn">
                                    <div id="loaderIcon" class="spinner-border spinner-border-sm" role="status" style="display: none">
                                        <span class="visually-hidden">Loading...</span>
                                    </div> Submit
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="modal fade" id="rejectBooking" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog  modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Reject Booking</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form id="rejectBookingForm" method="post">
                            @csrf
                            <div class="modal-body">

                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-warning editBtn">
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
            @section('scripts')
                <script>
                    $('#rejectBooking').on('show.bs.modal', function (e) {
                        let modal = $(this)
                        modal.find('.modal-body').html(loadingUI());
                        let button = $(e.relatedTarget);
                        let id = button.data('bs-id');
                        //alert(id); return
                        modal.find('.modal-body').load(`/booking/${id}/load`);
                    })
                    $('#approveBooking').on('show.bs.modal', function (e) {
                        let modal = $(this)
                        modal.find('.modal-body').html(loadingUI());
                        let button = $(e.relatedTarget);
                        let id = button.data('bs-id');
                        //alert(id); return
                        modal.find('.modal-body').load(`/booking/${id}/show-approve-form`);
                    })
                    $('#receivePayment').on('show.bs.modal', function (e) {
                        let modal = $(this)
                        modal.find('.modal-body').html(loadingUI());
                        let button = $(e.relatedTarget);
                        let id = button.data('bs-id');
                        //alert(id); return
                        modal.find('.modal-body').load(`/booking/${id}/receive-payment`);
                    })
                    $('#addDiscount').on('show.bs.modal', function (e) {
                        let modal = $(this)
                        modal.find('.modal-body').html(loadingUI());
                        let button = $(e.relatedTarget);
                        let id = button.data('bs-id');
                        //alert(id); return
                        modal.find('.modal-body').load(`/booking/${id}/add-discount`);
                    })
                    $('#addCharge').on('show.bs.modal', function (e) {
                        let modal = $(this)
                        modal.find('.modal-body').html(loadingUI());
                        let button = $(e.relatedTarget);
                        let id = button.data('bs-id');
                        //alert(id); return
                        modal.find('.modal-body').load(`/booking/${id}/add-charge`);
                    })
                    $('#editDiscount').on('show.bs.modal', function (e) {
                        let modal = $(this)
                        modal.find('.modal-body').html(loadingUI());
                        let button = $(e.relatedTarget);
                        let id = button.data('bs-id');
                        //alert(id); return
                        modal.find('.modal-body').load(`/booking/${id}/edit-discount`);
                    })
                    $('#extendDue').on('show.bs.modal', function (e) {
                        let modal = $(this)
                        modal.find('.modal-body').html(loadingUI());
                        let button = $(e.relatedTarget);
                        let id = button.data('bs-id');
                        //alert(id); return
                        modal.find('.modal-body').load(`/booking/${id}/due/extension`);
                    })
                    $('#paymentSchedules').on('show.bs.modal', function (e) {
                        let modal = $(this)
                        modal.find('.modal-body').html(loadingUI());
                        let button = $(e.relatedTarget);
                        let id = button.data('bs-id');
                        //alert(id); return
                        modal.find('.modal-body').load(`/booking/${id}/schedules`);
                    })
                    $('#editCostWords').on('show.bs.modal', function (e) {
                        let modal = $(this)
                        modal.find('.modal-body').html(loadingUI());
                        let button = $(e.relatedTarget);
                        let id = button.data('bs-id');
                        //alert(id); return
                        modal.find('.modal-body').load(`/booking/${id}/edit`);
                    })

                    $('#rejectBookingForm').submit(function (e) {
                        e.preventDefault()
                        const form = $(this);
                        let formData = form.serialize();
                        let modal = $('#rejectBooking')
                        //alert(formData); return
                        modal.block({ message : loadingUI() })
                        $.ajax({
                            url : '/booking/reject',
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

                    $('#approveBookingForm').submit(function (e) {
                        e.preventDefault()
                        const form = $(this);
                        let formData = form.serialize();
                        let modal = $('#approveBooking')
                        //alert(formData); return

                        modal.block({ message : loadingUI() })
                        $.ajax({
                            url : '/booking/approve',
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

                    $('#editCostWordsForm').submit(function (e) {
                        e.preventDefault()
                        const form = $(this);
                        let formData = form.serialize();
                        let modal = $('#editCostWords')
                        //alert(formData); return

                        modal.block({ message : loadingUI() })
                        $.ajax({
                            url : '/booking/cost-words/update',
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

                    $('#receivePaymentForm').submit(function (e) {
                        e.preventDefault()
                        let formData = new FormData(this);
                        let modal = $('#receivePayment')
                        //alert(formData); return

                        modal.block({ message : loadingUI() })
                        $.ajax({
                            url : '/booking/receive-payment',
                            type : 'POST',
                            dataType : 'json',
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            processData: false,
                            contentType: false,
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

                    $('#discountForm').submit(function (e) {
                        e.preventDefault()
                        let formData = new FormData(this);
                        let modal = $('#addDiscount')
                        const bookingId = formData.get('bookingId');
                        //alert(bookingId); return

                        modal.block({ message : loadingUI() })
                        $.ajax({
                            url : `/booking/${bookingId}/add-discount`,
                            type : 'POST',
                            dataType : 'json',
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            processData: false,
                            contentType: false,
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

                    $('#chargeForm').submit(function (e) {
                        e.preventDefault()
                        let formData = new FormData(this);
                        let modal = $('#addCharge')
                        const bookingId = formData.get('bookingId');
                        //alert(bookingId); return

                        modal.block({ message : loadingUI() })
                        $.ajax({
                            url : `/booking/${bookingId}/add-charge`,
                            type : 'POST',
                            dataType : 'json',
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            processData: false,
                            contentType: false,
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

                    $('#editDiscountForm').submit(function (e) {
                        e.preventDefault()
                        let formData = new FormData(this);
                        let modal = $('#editDiscount')
                        const bookingId = formData.get('bookingId');
                        //alert(bookingId); return

                        modal.block({ message : loadingUI() })
                        $.ajax({
                            url : `/booking/${bookingId}/edit-discount`,
                            type : 'POST',
                            dataType : 'json',
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            processData: false,
                            contentType: false,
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

                    $('#extensionForm').submit(function (e) {
                        e.preventDefault()
                        let formData = new FormData(this);
                        let modal = $('#extendDue')
                        const bookingId = formData.get('bookingId');
                        //alert(bookingId); return

                        modal.block({ message : loadingUI() })
                        $.ajax({
                            url : `/booking/${bookingId}/due/extension`,
                            type : 'POST',
                            dataType : 'json',
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                            },
                            processData: false,
                            contentType: false,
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

                    function approveBooking(id) {
                        Swal.fire({
                            text: "Are you sure to perform this operation?",
                            icon: "question",
                            showCancelButton: true,
                            confirmButtonText: "Yes, Approve!",
                        }).then((result) => {
                            if (result.isConfirmed) {

                                $.blockUI({ message: loadingUI() });

                                $.ajax({
                                    url: `/booking/${id}/approve`,
                                    type: 'POST',
                                    headers: {
                                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                    },
                                    dataType: 'json',
                                    success:function (response) {
                                        if(response.status === 'success'){
                                            notifySuccess(response.message)
                                            window.location.reload();
                                        }
                                    },
                                    error:function (xhr) {
                                        notifyError(xhr.responseJSON?.message)
                                    },
                                    complete:function () {
                                        $.unblockUI();
                                    }
                                })
                            }
                        });
                    }

                    function removeDiscount(id) {
                        Swal.fire({
                            text: "Are you sure to perform this operation?",
                            icon: "question",
                            showCancelButton: true,
                            confirmButtonText: "Yes, Remove!",
                        }).then((result) => {
                            if (result.isConfirmed) {

                                $.blockUI({ message: loadingUI() });

                                $.ajax({
                                    url: `/booking/${id}/discount/remove`,
                                    type: 'DELETE',
                                    headers: {
                                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                    },
                                    dataType: 'json',
                                    success:function (response) {
                                        if(response.status === 'success'){
                                            notifySuccess(response.message)
                                            window.location.reload();
                                        }
                                    },
                                    error:function (xhr) {
                                        notifyError(xhr.responseJSON?.message)
                                    },
                                    complete:function () {
                                        $.unblockUI();
                                    }
                                })
                            }
                        });
                    }
                </script>
            @endsection
            @include('system.pages.all_footer')
