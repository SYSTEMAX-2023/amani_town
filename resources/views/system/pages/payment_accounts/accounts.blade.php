@include('system.pages.staff_header')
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
                            <li class="breadcrumb-item active" aria-current="page"> Payment Accounts </li>
                        </ol>
                    </nav>
                </div>
            </div>
            <!--end breadcrumb-->

            <div class="card">
                <div class="card-header">
                    <h6>
                        Payment Account List
                        @canPerm('payment-accounts.create')
                        <a href="javascript:;" class="btn btn-sm btn-success bx-pull-right" data-bs-toggle="modal" data-bs-target="#addPaymentAccount">
                            <i class="bx bx-plus"></i> Add New
                        </a>
                        @endcanPerm
                    </h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                            <tr>
                                <th>SN</th>
                                <th>Merchant Name</th>
                                <th>Account Name</th>
                                <th>Account Number</th>
{{--                                <th>Swift Code</th>--}}
                                <th>Created At</th>
                                {{--                                <th>Status</th>--}}
                                <th>Action</th>
                            </tr>
                            </thead>
                            <tbody>
                            @if($accounts->count())
                                @foreach($accounts as $key => $account)
                                    <tr>
                                        <td>{{ $key + 1 }}</td>
                                        <td>{{ optional($account)->merchant_name ?: 'GENENTER' }}</td>
                                        <td>{{ optional($account)->account_name ?: 'CASH' }}</td>
                                        <td>{{ optional($account)->account_number ?: 'CASH' }}</td>
{{--                                        <td>{{ optional($account)->swift_code }}</td>--}}
                                        <td>{{ date('F d, Y', strtotime($account->created_at)) }}</td>
                                        {{--                                        <td>--}}
                                        {{--                                            @if($account->status === 'active')--}}
                                        {{--                                                <span class="badge p-1 bg-success text-white">Active</span>--}}
                                        {{--                                            @endif--}}
                                        {{--                                            @if($account->status === 'suspended')--}}
                                        {{--                                                <span class="badge p-1 bg-danger text-white">Suspended</span>--}}
                                        {{--                                            @endif--}}
                                        {{--                                        </td>--}}
                                        <td>
                                            @canPerm('payment-accounts.update')
                                            <a href="javascript:;" class="btn btn-sm btn-success" title="Edit" data-bs-toggle="modal" data-bs-id="{{$account->id}}" data-bs-target="#editPaymentAccount"><i class="bx bx-pencil"></i> Edit</a>
                                            @endcanPerm
                                            @canPerm('payment-accounts.delete')
                                            <a href="javascript:;" class="btn btn-sm btn-danger" title="Delete" onclick="deletePaymentAccount({{$account->id}})"><i class="bx bx-trash"></i> Delete</a>
                                            @endcanPerm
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

            <div class="modal fade" id="addPaymentAccount" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog  modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Add Payment Account </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form id="paymentAccountForm" method="post">
                            @csrf
                            <div class="modal-body">
                                <div class="row g-2">
                                    <div class="col-md-12">
                                        <label for="merchantName" class="form-label">Merchant Name</label>
                                        <input type="text" class="form-control" name="merchant_name" id="merchantName" placeholder="Eg. CRDB, NMB, MPESA, MIXX BY YAS" required>
                                    </div>
                                    <div class="col-md-12">
                                        <label for="accountName" class="form-label">Account Name</label>
                                        <input type="text" class="form-control" name="account_name" id="accountName" placeholder="Account name" required>
                                    </div>
                                    <div class="col-md-12">
                                        <label for="accountNumber" class="form-label">Account Number</label>
                                        <input type="text" class="form-control" name="account_number" id="accountNumber" placeholder="Account number">
                                    </div>
{{--                                    <div class="col-md-12">--}}
{{--                                        <label for="swiftCode" class="form-label">Swift Code</label>--}}
{{--                                        <input type="text" class="form-control" name="swift_code" id="swiftCode" placeholder="Swift code" required>--}}
{{--                                    </div>--}}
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
            <div class="modal fade" id="editPaymentAccount" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog  modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Edit Payment Account </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form id="editPaymentAccountForm" method="post">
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
                    $('#addPaymentAccount').on('show.bs.modal', function () {
                        //alert('shown')
                        $('#paymentAccountForm').trigger('reset')
                    })
                    $('#editPaymentAccount').on('show.bs.modal', function (e) {
                        let modal = $(this)
                        modal.find('.modal-body').html(loadingUI());
                        let button = $(e.relatedTarget);
                        let id = button.data('bs-id');
                        //alert(id); return
                        modal.find('.modal-body').load(`/settings/payment-account/${id}/load`);
                    })

                    $('#paymentAccountForm').submit(function (e) {
                        e.preventDefault()
                        const form = $(this);
                        let formData = form.serialize();
                        let modal = $('#addPaymentAccount')
                        //alert(formData); return
                        modal.block({ message : loadingUI() })
                        $.ajax({
                            url : '/settings/payment-account/add',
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

                    $('#editPaymentAccountForm').submit(function (e) {
                        e.preventDefault()
                        const form = $(this);
                        let formData = form.serialize();
                        let modal = $('#editPaymentAccount')
                        //alert(formData); return

                        modal.block({ message : loadingUI() })
                        $.ajax({
                            url : '/settings/payment-account/update',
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

                    function deletePaymentAccount(id) {
                        Swal.fire({
                            text: "Are you sure to perform this operation?",
                            icon: "question",
                            showCancelButton: true,
                            confirmButtonText: "Yes, Delete!",
                        }).then((result) => {
                            if (result.isConfirmed) {

                                $.blockUI({ message: loadingUI() });

                                $.ajax({
                                    url: `/settings/payment-account/${id}/delete`,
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
