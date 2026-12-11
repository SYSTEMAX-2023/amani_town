@include('system.pages.staff_header')

<div class="page-wrapper">
    <!--page-content-wrapper-->
    <div class="page-content-wrapper">
        <div class="page-content">
            <!--breadcrumb-->
            <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
                <div class="breadcrumb-title pe-3">Customer</div>
                <div class="ps-3">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 p-0">
                            <li class="breadcrumb-item"><a href="javascript:;"><i class="bx bx-coin"></i></a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page"> Customer List</li>
                        </ol>
                    </nav>
                </div>
                <div class="ms-auto"></div>
            </div>
            <!--end breadcrumb-->
            <div class="row">
                <div class="col-xl-12 mx-auto">
                    <hr>
                    <div class="card border-top border-0 border-4 border-primary">
                        <div class="card-body p-5">
                            <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addCustomerModal" style="float:right">+ Add Customer</button>

                            <div class="card-title d-flex align-items-center">
                                <div><i class="bx bxs-group me-1 font-22 text-primary"></i>
                                </div>
                                <h5 class="mb-0 text-primary">Customer List</h5>
                            </div>
                            <hr>
                            <div class="table-responsive">
                                <table id="example" class="table table-striped table-bordered" style="width:100%">
                                    <thead>
                                    <tr>
                                        <th>SN</th>
                                        <th>Customer Name</th>
                                        <th>Phone</th>
                                        <th>Email</th>
                                        <th>Address</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @foreach ($user as $index => $data)
                                        <tr>
                                            <td>{{ @$index+1 }}</td>
                                            <td><a href="{{ route('customer-profile', base64_encode($data->id)) }}">{{ @$data->fname }} {{ @$data->lname }} </a></td>
                                            <td>{{ @$data->phone }}</td>
                                            <td>{{ @$data->email }}</td>
                                            <td>{{ @$data->address }}</td>
                                            <td>
                                                @if($data->status === 'active')
                                                    <span class="badge bg-success text-uppercase p-1 rounded">{{ $data->status }}</span>
                                                @endif
                                                @if($data->status === 'suspended')
                                                    <span class="badge bg-danger text-uppercase p-1 rounded">{{ $data->status }}</span>
                                                @endif
                                            <td>
                                                @canPerm('users.update')
                                                <a href="javascript:;" data-bs-toggle="modal" data-bs-target="#editCustomerModal{{ @$data->id }}" class="btn btn-sm btn-success" title="Edit Customer"> <i class="bx bx-edit"></i></a>
                                                @endcanPerm
                                                @canPerm('users.delete')
                                                <a href="javascript:;" class="btn btn-sm btn-danger" title="Delete Customer" onclick="deleteCustomer({{ $data->id }})"> <i class="bx bx-trash"></i></a>
                                                @endcanPerm
                                                <div class="modal fade" id="editCustomerModal{{ $data->id }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                    <div class="modal-dialog modal-lg">
                                                        <div class="modal-content">
                                                            <div class="modal-header">
                                                                <h5 class="modal-title" id="exampleModalLabel">Edit Customer</h5>
                                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                            </div>
                                                            <form id="editCustomerForm{{ $data->id }}" method="post" enctype="multipart/form-data">
                                                                @csrf
                                                                <div class="modal-body">
                                                                    <div class="row g-2 mb-2 rounded shadow-sm border border-1 p-2 bg-light">
                                                                        <input type="hidden" name="user" value="{{ $data->id }}" readonly>
                                                                        <div class="col-md-6">
                                                                            <label for="fname" class="form-label">First Name <sup class="text-danger">**</sup></label>
                                                                            <input type="text" class="form-control" id="fname" name="fname" value="{{ $data->fname }}" placeholder="Enter first name" required>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <label for="lname" class="form-label">Last Name <sup class="text-danger">**</sup></label>
                                                                            <input type="text" class="form-control" id="lname" name="lname" value="{{ $data->lname }}" placeholder="Enter last name" required>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <label for="user_email" class="form-label">Email <sup class="text-danger">**</sup></label>
                                                                            <input type="email" class="form-control" id="user_email" value="{{ $data->email }}" name="email" placeholder="Enter email" required>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <label for="phone" class="form-label">Phone Number <sup class="text-danger">**</sup></label>
                                                                            <input type="tel" class="form-control" id="phone" name="phone" value="{{ $data->phone }}" placeholder="Enter phone number" required>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <label for="nin" class="form-label">NIN (NIDA) <sup class="text-danger">**</sup></label>
                                                                            <input type="number" class="form-control" id="nin" name="nin" value="{{ $data->nida_number }}" placeholder="National Identification Number" required>
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                            <label for="attachment" class="form-label">ID Attachment:</label>
                                                                            <input type="file" class="form-control" id="attachment" name="id_attachment" accept=".png, .jpg, .jpeg, .pdf, .svg">
                                                                        </div>
                                                                        <div class="col-md-6 mb-2">
                                                                            <label for="address" class="form-label">Address <sup class="text-danger">**</sup></label>
                                                                            <input type="text" class="form-control" id="address" name="address" value="{{ $data->address }}" placeholder="Enter physical address" required>
                                                                        </div>
                                                                        <div class="col-md-6 mb-2">
                                                                            <label for="region" class="form-label">Region <sup class="text-danger">**</sup></label>
                                                                            <input type="text" class="form-control" id="region" name="region" value="{{ $data->region }}" placeholder="Enter region" required>
                                                                        </div>
                                                                        <div class="col-md-6 mb-2">
                                                                            <label for="district" class="form-label">District <sup class="text-danger">**</sup></label>
                                                                            <input type="text" class="form-control" id="district" name="district" value="{{ $data->district }}" placeholder="Enter district" required>
                                                                        </div>
                                                                        <div class="col-md-6 mb-2">
                                                                            <label for="ward" class="form-label">Ward <sup class="text-danger">**</sup></label>
                                                                            <input type="text" class="form-control" id="ward" name="ward" value="{{ $data->ward }}" placeholder="Enter ward" required>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="modal-footer">
                                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                                                        Close
                                                                    </button>
                                                                    <button type="submit " class="btn btn-primary">Submit</button>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>

                                    @endforeach
                                    </tbody>
                                    <tfoot></tfoot>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!--end page-content-wrapper-->
        </div>

        <div class="modal fade" id="addCustomerModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Register Customer</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form id="addCustomerForm" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="modal-body">
                            <div class="row g-2"><h6 class="text-uppercase">1. Applicant Details</h6></div>
                            <div class="row g-2 mb-2 rounded shadow-sm border border-1 p-2 bg-light">
                                <div class="col-md-6">
                                    <label for="fname" class="form-label">First Name <sup class="text-danger">**</sup></label>
                                    <input type="text" class="form-control" id="fname" name="fname" placeholder="Enter first name" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="lname" class="form-label">Last Name <sup class="text-danger">**</sup></label>
                                    <input type="text" class="form-control" id="lname" name="lname" placeholder="Enter last name" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="user_email" class="form-label">Email <sup class="text-danger">**</sup></label>
                                    <input type="email" class="form-control" id="user_email"  name="email" placeholder="Enter email" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="phone" class="form-label">Phone Number <sup class="text-danger">**</sup></label>
                                    <input type="tel" class="form-control" id="phone" name="phone" placeholder="Enter phone number" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="nin" class="form-label">NIN (NIDA) <sup class="text-danger">**</sup></label>
                                    <input type="number" class="form-control" id="nin" name="nin" placeholder="National Identification Number" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="attachment" class="form-label">ID Attachment:</label>
                                    <input type="file" class="form-control" id="attachment" name="id_attachment" accept=".png, .jpg, .jpeg, .pdf, .svg">
                                </div>
                                <div class="col-md-6 mb-2">
                                    <label for="address" class="form-label">Address <sup class="text-danger">**</sup></label>
                                    <input type="text" class="form-control" id="address" name="address" placeholder="Enter physical address" required>
                                </div>
                                <div class="col-md-6 mb-2">
                                    <label for="region" class="form-label">Region <sup class="text-danger">**</sup></label>
                                    <input type="text" class="form-control" id="region" name="region" placeholder="Enter region" required>
                                </div>
                                <div class="col-md-6 mb-2">
                                    <label for="district" class="form-label">District <sup class="text-danger">**</sup></label>
                                    <input type="text" class="form-control" id="district" name="district" placeholder="Enter district" required>
                                </div>
                                <div class="col-md-6 mb-2">
                                    <label for="ward" class="form-label">Ward <sup class="text-danger">**</sup></label>
                                    <input type="text" class="form-control" id="ward" name="ward" placeholder="Enter ward" required>
                                </div>
                                {{--                            <div class="col-md-6 mb-2">--}}
                                {{--                                <label for="region" class="form-label">Region:</label>--}}
                                {{--                                <select class="form-control" id="region" name="region" required>--}}
                                {{--                                    <option value="">-- Select region --</option>--}}
                                {{--                                    @if($regions->count())--}}
                                {{--                                        @foreach($regions as $region)--}}
                                {{--                                            <option value="{{ $region->id }}">{{ $region->region_name }}</option>--}}
                                {{--                                        @endforeach--}}
                                {{--                                    @endif--}}
                                {{--                                </select>--}}
                                {{--                            </div>--}}
                                {{--                            <div class="col-md-6 mb-2">--}}
                                {{--                                <label for="district" class="form-label">District:</label>--}}
                                {{--                                <select class="form-control" id="district" name="district" required>--}}

                                {{--                                </select>--}}
                                {{--                            </div>--}}
                                {{--                            <div class="col-md-6 mb-2">--}}
                                {{--                                <label for="ward" class="form-label">Ward:</label>--}}
                                {{--                                <select class="form-control" id="ward" name="ward" required>--}}

                                {{--                                </select>--}}
                                {{--                            </div>--}}
                            </div>
                            <div class="row g-2 mt-3"><h6 class="text-uppercase">2. Next of kin details</h6></div>
                            <div class="row g-2 mb-2 rounded shadow-sm border border-1 p-2 bg-light">
                                <h6 class="text-uppercase">First next of kin</h6>
                                <div class="col-md-6">
                                    <label for="nok_name" class="form-label">Full Name <sup class="text-danger">**</sup></label>
                                    <input type="text" class="form-control" id="nok_name" name="nok_name" placeholder="Next of kin name" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="nok_relation" class="form-label">Relation <sup class="text-danger">**</sup></label>
                                    <select class="form-control" id="nok_relation" name="nok_relation" required>
                                        <option value="" selected>-- select option --</option>
                                        <option value="Father">Father</option>
                                        <option value="Mother">Mother</option>
                                        <option value="Guardian">Guardian</option>
                                        <option value="Sibling">Sibling</option>
                                        <option value="Relative">Relative</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="nok_email" class="form-label">Email</label>
                                    <input type="email" class="form-control" id="nok_email"  name="nok_email" placeholder="Next of kin email">
                                </div>
                                <div class="col-md-6">
                                    <label for="nok_phone" class="form-label">Phone Number <sup class="text-danger">**</sup></label>
                                    <input type="tel" class="form-control" id="nok_phone" name="nok_phone" placeholder="Next of kin phone" required>
                                </div>
                                <div class="col-md-12 mb-2">
                                    <label for="nok_address" class="form-label">Address <sup class="text-danger">**</sup></label>
                                    <input type="text" class="form-control" id="nok_address" name="nok_address" placeholder="Next of kin address" required>
                                </div>
                            </div>
                            <div class="row g-2 mb-2 mt-2 rounded shadow-sm border border-1 p-2 bg-light">
                                <h6 class="text-uppercase">Second next of kin</h6>
                                <div class="col-md-6">
                                    <label for="nok2_name" class="form-label">Full Name <sup class="text-danger">**</sup></label>
                                    <input type="text" class="form-control" id="nok2_name" name="nok2_name" placeholder="Next of kin name" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="nok2_relation" class="form-label">Relation <sup class="text-danger">**</sup></label>
                                    <select class="form-control" id="nok2_relation" name="nok2_relation" required>
                                        <option value="" selected>-- select option --</option>
                                        <option value="Father">Father</option>
                                        <option value="Mother">Mother</option>
                                        <option value="Guardian">Guardian</option>
                                        <option value="Sibling">Sibling</option>
                                        <option value="Relative">Relative</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label for="nok2_email" class="form-label">Email:</label>
                                    <input type="email" class="form-control" id="nok2_email"  name="nok2_email" placeholder="Next of kin email">
                                </div>
                                <div class="col-md-6">
                                    <label for="nok2_phone" class="form-label">Phone Number <sup class="text-danger">**</sup></label>
                                    <input type="tel" class="form-control" id="nok2_phone" name="nok2_phone" placeholder="Next of kin phone" required>
                                </div>
                                <div class="col-md-12 mb-2">
                                    <label for="nok2_address" class="form-label">Address <sup class="text-danger">**</sup></label>
                                    <input type="text" class="form-control" id="nok2_address" name="nok2_address" placeholder="Next of kin address" required>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                Close
                            </button>
                            <button type="submit " class="btn btn-primary">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        @section('scripts')
        <script>
            $('#addCustomerForm').on('submit', function (e) {
                e.preventDefault();
                let formData = new FormData(this);
                const modal = $('#addCustomerModal');

                modal.block({ message: loadingUI() });
                $.ajax({
                    url: '/customer/add',
                    type: 'POST',
                    processData: false,
                    contentType: false,
                    data: formData,
                    success: function (response) {
                        if(response.status === 'success'){
                            notifySuccess(response.message)

                            setTimeout(()=> { window.location.reload() }, 1000)
                        }
                    },
                    error: function (xhr) {
                        notifyError(xhr.responseJSON?.message)
                    },
                    complete: function(){
                        modal.unblock()
                    }
                });
            });

            $('form[id^="editCustomerForm"]').on('submit', function (e) {
                e.preventDefault();
                let formData = new FormData(this);
                let modal = $('div[id^="editCustomerModal"]');

                modal.block({ message: loadingUI() });
                $.ajax({
                    url: '/customer/update',
                    method: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function (response) {
                        if(response.status === 'success'){
                            notifySuccess(response.message);
                            setTimeout(() => { window.location.reload() }, 1000)
                        }
                    },
                    error: function (xhr) {
                        notifyError(xhr.responseJSON?.message)
                    },
                    complete: function(){
                        modal.unblock()
                    }
                });
            });

            function deleteCustomer(customer) {
                Swal.fire({
                    text: "Are you sure to perform this operation?",
                    icon: "question",
                    showCancelButton: true,
                    confirmButtonText: "Yes, Delete!",
                }).then((result) => {
                    if (result.isConfirmed) {

                        $.blockUI({ message: loadingUI() });

                        $.ajax({
                            url: `/customer/${customer}/delete`,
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

        </script>
        @endsection
@include('system.pages.all_footer')
