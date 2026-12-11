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
                        <div class="breadcrumb-title pe-3">Settings</div>
                        <div class="ps-3">
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb mb-0 p-0">
                                    <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-cog"></i></a>
                                    </li>
                                    <li class="breadcrumb-item active" aria-current="page"> Payment Methods </li>
                                </ol>
                            </nav>
                        </div>
                    </div>
        <!--end breadcrumb-->

            <div class="card">
                <div class="card-header">
                    <h6>
                        Payments Method List
                        <a href="javascript:;" class="btn btn-sm btn-success bx-pull-right" data-bs-toggle="modal" data-bs-target="#addPaymentMethod">
                            <i class="bx bx-plus"></i> Add New
                        </a>
                    </h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                            <tr>
                                <th>SN</th>
                                <th>Method Name</th>
                                <th>Created At</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                            </thead>
                            <tbody>
                            @if($methods->count())
                                @foreach($methods as $key => $method)
                                    <tr>
                                        <td>{{ $key + 1 }}</td>
                                        <td>{{ optional($method)->name }}</td>
                                        <td>{{ date('F d, Y', strtotime($method->created_at)) }}</td>
                                        <td>
                                            @if($method->status === 'active')
                                                <span class="badge p-1 bg-success text-white">Active</span>
                                            @endif
                                            @if($method->status === 'suspended')
                                                <span class="badge p-1 bg-danger text-white">Suspended</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="javascript:;" class="btn btn-sm btn-success" title="Edit" data-bs-toggle="modal" data-bs-id="{{$method->id}}" data-bs-target="#editPaymentMethod"><i class="bx bx-pencil"></i> Edit</a>
                                            <a href="javascript:;" class="btn btn-sm btn-danger" title="Delete" onclick="deletePaymentMethod({{$method->id}})"><i class="bx bx-trash"></i> Delete</a>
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

            <div class="modal fade" id="addPaymentMethod" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog  modal-md">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Add Payment Method </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form id="paymentMethodForm" method="post">
                            @csrf
                            <div class="modal-body">
                                <div class="row g-3">
                                    <div class="col-md-12">
                                        <label for="methodName" class="form-label">Method Name</label>
                                        <input type="text" class="form-control" name="name" id="methodName" placeholder="eg, Cash, Bank, Mpesa ..." required>
                                    </div>
                                </div>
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
            <div class="modal fade" id="editPaymentMethod" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog  modal-md">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Edit Payment Method </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form id="editPaymentMethodForm" method="post">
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
                    $('#addPaymentMethod').on('show.bs.modal', function () {
                        //alert('shown')
                        $('#paymentMethodForm').trigger('reset')
                    })
                    $('#editPaymentMethod').on('show.bs.modal', function (e) {
                        let modal = $(this)
                        modal.find('.modal-body').html(loadingUI());
                        let button = $(e.relatedTarget);
                        let id = button.data('bs-id');
                        //alert(id); return
                        modal.find('.modal-body').load(`/settings/payment-method/${id}/load`);
                    })

                    $('#paymentMethodForm').submit(function (e) {
                        e.preventDefault()
                        const form = $(this);
                        let formData = form.serialize();
                        let modal = $('#addPaymentMethod')
                        //alert(formData); return
                        modal.block({ message : loadingUI() })
                        $.ajax({
                            url : '/settings/payment-method/add',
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

                    $('#editPaymentMethodForm').submit(function (e) {
                        e.preventDefault()
                        const form = $(this);
                        let formData = form.serialize();
                        let modal = $('#editPaymentMethod')
                        //alert(formData); return

                        modal.block({ message : loadingUI() })
                        $.ajax({
                            url : '/settings/payment-method/update',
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

                    function deletePaymentMethod(id) {
                        Swal.fire({
                            text: "Are you sure to perform this operation?",
                            icon: "question",
                            showCancelButton: true,
                            confirmButtonText: "Yes, Delete!",
                        }).then((result) => {
                            if (result.isConfirmed) {

                                $.blockUI({ message: loadingUI() });

                                $.ajax({
                                    url: `/settings/payment-method/${id}/delete`,
                                    type: 'delete',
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
