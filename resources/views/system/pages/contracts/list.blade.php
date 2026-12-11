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
                <div class="breadcrumb-title pe-3">Contracts</div>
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
                        Contract List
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
                                <th>Booking Ref</th>
                                <th>Customer</th>
                                <th>Plot Label</th>
                                <th>Contract Status</th>
{{--                                <th>Payment Status</th>--}}
                                <th>Attachment</th>
                                <th>Description</th>
{{--                                <th>Attachment</th>--}}
{{--                                <th>Allocations</th>--}}
                                <th>Actions</th>
                            </tr>
                            </thead>
                            <tbody>
                            @if($contracts->count())
                                @foreach ($contracts as $key => $data)
                                    <tr>
                                        <td>{{ $key + 1 }}</td>
{{--                                        <td>{{ date('F d, Y', strtotime($data->created_at)) }}</td>--}}
{{--                                        <td>{{ @$data->reference }}</td>--}}
                                        <td>{{ @$data->booking->bk_reference }}</td>
                                        <td>
                                            <a href="{{ $data->booking->bookingUser->id ? route('customer-profile', base64_encode($data->booking->bookingUser->id)) : 'javascript:;' }}">
                                                {{ $data->booking->bookingUser->fname }} {{ $data->booking->bookingUser->lname }}
                                            </a>
                                        </td>
                                        <td>{{ @$data->booking->bookingPlot->plot_code }}</td>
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
                                        <td>
                                            @if($data->signed_attachment)
                                                <a href="{{ asset('storage/'.$data->signed_attachment) }}" title="Preview" target="_blank" class="btn btn-sm btn-outline-primary"><i class="bx bx-show"></i></a>
                                                <a href="{{ asset('storage/'.$data->signed_attachment) }}" title="Download" class="btn btn-sm btn-outline-primary" download><i class="bx bx-download"></i></a>
                                            @endif
                                        </td>
                                        <td>{{ $data->description ?: 'N/A' }}</td>
{{--                                        <td>--}}
{{--                                            @if($data->status === 'approved')--}}
{{--                                                <a class="dropdown-item" href="javascript:;" data-bs-toggle="modal" data-bs-target="#paymentAllocations" data-bs-id="{{ $data->id }}"><i class="bx bx-show"> </i> View</a>--}}
{{--                                            @endif--}}
{{--                                        </td>--}}
                                        <td class="text-center">
                                            <div class="dropdown options ms-auto">
                                                <div class="dropdown-toggle dropdown-toggle-nocaret" data-bs-toggle="dropdown">
                                                    <a href="javascript:;" class="btn btn-sm"><i class='bx bx-list-check'></i></a>
                                                </div>
                                                <ul class="dropdown-menu">
{{--                                                    @if($data->status === 'approved')--}}
{{--                                                        <li><a class="dropdown-item" href="javascript:;" data-bs-toggle="modal" data-bs-target="#paymentAllocations" data-bs-id="{{ $data->id }}"><i class="bx bx-show"> </i> Allocations</a></li>--}}
{{--                                                        <li><a class="dropdown-item" href="javascript:;" data-bs-toggle="modal" data-bs-target="#paymentSchedules" data-bs-id="{{ $data->booking_id }}"><i class="bx bx-show"> </i> Schedules</a></li>--}}
{{--                                                    @endif--}}
                                                    @if($data->status === 'pending')
                                                        @canPerm('contracts.approve')
                                                        <li><a class="dropdown-item" href="javascript:;" data-bs-toggle="modal" data-bs-target="#approveContract" data-bs-id="{{ $data->id }}"><i class="bx bx-check-circle"> </i> Approve</a></li>
                                                        @endcanPerm
                                                        @canPerm('contracts.reject')
                                                        <li><a class="dropdown-item" href="javascript:;" data-bs-toggle="modal" data-bs-target="#rejectContract" data-bs-id="{{ $data->id }}"><i class="bx bx-x"> </i> Reject</a></li>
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

            <div class="modal fade" id="approveContract" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog  modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Approve Contract</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form id="approveContractForm" method="post">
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
            <div class="modal fade" id="rejectContract" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog  modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Reject Contract</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form id="rejectContractForm" method="post">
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
            @section('scripts')
                <script>
                    $('#rejectContract').on('show.bs.modal', function (e) {
                        let modal = $(this)
                        modal.find('.modal-body').html(loadingUI());
                        let button = $(e.relatedTarget);
                        let id = button.data('bs-id');
                        //alert(id); return
                        modal.find('.modal-body').load(`/contract/${id}/reject`);
                    })
                    $('#approveContract').on('show.bs.modal', function (e) {
                        let modal = $(this)
                        modal.find('.modal-body').html(loadingUI());
                        let button = $(e.relatedTarget);
                        let id = button.data('bs-id');
                        //alert(id); return
                        modal.find('.modal-body').load(`/contract/${id}/approve`);
                    })

                    $('#rejectContractForm').submit(function (e) {
                        e.preventDefault()
                        const form = $(this);
                        let formData = form.serialize();
                        let modal = $('#rejectContract')
                        //alert(formData); return
                        modal.block({ message : loadingUI() })
                        $.ajax({
                            url : '/contract/reject',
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

                    $('#approveContractForm').submit(function (e) {
                        e.preventDefault()
                        const form = $(this);
                        let formData = form.serialize();
                        let modal = $('#approveContract')
                        //alert(formData); return

                        modal.block({ message : loadingUI() })
                        $.ajax({
                            url : '/contract/approve',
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
