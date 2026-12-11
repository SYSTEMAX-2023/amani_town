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
                            <li class="breadcrumb-item active" aria-current="page"> Contract Witnesses </li>
                        </ol>
                    </nav>
                </div>
            </div>
            <!--end breadcrumb-->

            <div class="card">
                <div class="card-header">
                    <h6>
                        List
                        @canPerm('contract-witness.create')
                        <a href="javascript:;" class="btn btn-sm btn-success bx-pull-right" data-bs-toggle="modal" data-bs-target="#addContractWitness">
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
                                <th>Name</th>
                                <th>Title</th>
                                <th>Phone</th>
                                <th>Address</th>
                                <th>Category</th>
                                <th>Assigned Area</th>
                                <th>Show On Contract</th>
                                <th>Action</th>
                            </tr>
                            </thead>
                            <tbody>
                            @if($witnesses->count())
                                @foreach($witnesses as $key => $witness)
                                    <tr>
                                        <td>{{ $key + 1 }}</td>
                                        <td>{{ optional($witness)->name }}</td>
                                        <td>{{ optional($witness)->title }}</td>
                                        <td>{{ optional($witness)->phone }}</td>
                                        <td>{{ optional($witness)->address }}</td>
                                        <td>{{ $witness->category === 'gov' ? 'Government Side' : 'Land Owner Side' }}</td>
                                        <td>{{ optional($witness->area)->name ?: 'N/A' }}</td>
                                        <td>{{ $witness->show_on_contract ? 'Yes' : 'No' }}</td>
                                        <td>
                                            @canPerm('contract-witness.update')
                                            <a href="javascript:;" class="btn btn-sm btn-success" title="Edit" data-bs-toggle="modal" data-bs-id="{{$witness->id}}" data-bs-target="#editContractWitness"><i class="bx bx-pencil"></i> Edit</a>
                                            @endcanPerm
                                            @canPerm('contract-witness.delete')
                                            <a href="javascript:;" class="btn btn-sm btn-danger" title="Delete" onclick="deleteContractWitness({{$witness->id}})"><i class="bx bx-trash"></i> Delete</a>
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

            <div class="modal fade" id="addContractWitness" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog  modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Add Contract Witness </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form id="contractWitnessForm" method="post">
                            @csrf
                            <div class="modal-body">
                                <div class="row g-2">
                                    <div class="col-md-6">
                                        <label for="witnessName" class="form-label">Full Name</label>
                                        <input type="text" class="form-control" name="name" id="witnessName" placeholder="Enter full name" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="witnessTitle" class="form-label">Title</label>
                                        <input type="text" class="form-control" name="title" id="witnessTitle" placeholder="Enter title" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="witnessPhone" class="form-label">Phone</label>
                                        <input type="tel" class="form-control" name="phone" id="witnessPhone" placeholder="Enter phone" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="witnessAddress" class="form-label">Address</label>
                                        <input type="text" class="form-control" name="address" id="witnessAddress" placeholder="Enter address" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="witnessWard" class="form-label">Ward</label>
                                        <input type="text" class="form-control" name="ward" id="witnessWard" placeholder="Enter ward" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="witnessDistrict" class="form-label">District</label>
                                        <input type="text" class="form-control" name="district" id="witnessDistrict" placeholder="Enter district" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="witnessRegion" class="form-label">Region</label>
                                        <input type="text" class="form-control" name="region" id="witnessRegion" placeholder="Enter region" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="witnessCategory" class="form-label">Category</label>
                                        <select type="text" class="form-control" name="category" id="witnessCategory" required>
                                            <option value="">-- select option --</option>
                                            <option value="gov">Government Side</option>
                                            <option value="local">Land Owner Side</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="showOnContract" class="form-label">Show on contract?</label>
                                        <select type="text" class="form-control" name="show_on_contract" id="showOnContract" required>
                                            <option value="">-- select option --</option>
                                            <option value="1">Yes</option>
                                            <option value="0">No</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6 area_div" style="display: none">
                                        <label for="plotArea" class="form-label">Assign Area</label>
                                        <select type="text" class="form-control plot_area" name="area" id="plotArea">
                                            <option value="">-- select option --</option>
                                            @if($areas->count())
                                                @foreach($areas as $area)
                                                    <option value="{{ $area->id }}">{{ $area->name.', '.$area->address }}</option>
                                                @endforeach
                                            @endif
                                        </select>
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
            <div class="modal fade" id="editContractWitness" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog  modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Edit Contract Witness</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form id="editContractWitnessForm" method="post">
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
                    $('#addContractWitness').on('show.bs.modal', function () {
                        //alert('shown')
                        $('#contractWitnessForm').trigger('reset')
                    })

                    $('#editContractWitness').on('show.bs.modal', function (e) {
                        let modal = $(this)
                        modal.find('.modal-body').html(loadingUI());
                        let button = $(e.relatedTarget);
                        let id = button.data('bs-id');
                        //alert(id); return
                        modal.find('.modal-body').load(`/settings/contract-witness/${id}/load`);
                    })

                    $('#witnessCategory').on('change', function () {
                        let witCategory = $(this).val();
                        let areaDiv = $('.area_div');
                        //alert(`changed to ${witCategory}`)
                        if(witCategory === 'gov'){
                            areaDiv.css('display', 'block');
                            areaDiv.find('.plot_area').attr('required','required');
                        }else{
                            areaDiv.css('display', 'none');
                            areaDiv.find('.plot_area').removeAttr('required');
                        }
                    })

                    $(document).on('change','#editWitnessCategory', function () {
                        let witCategory = $(this).val();
                        let areaDiv = $('.edit_area_div');
                        //alert(`changed to ${witCategory}`)
                        if(witCategory === 'gov'){
                            areaDiv.css('display', 'block');
                            areaDiv.find('.edit_plot_area').attr('required','required');
                        }else{
                            areaDiv.css('display', 'none');
                            areaDiv.find('.edit_plot_area').removeAttr('required');
                            areaDiv.find('.edit_plot_area').val('');
                        }
                    })

                    $('#contractWitnessForm').submit(function (e) {
                        e.preventDefault()
                        const form = $(this);
                        let formData = form.serialize();
                        let modal = $('#addContractWitness')
                        //alert(formData); return
                        modal.block({ message : loadingUI() })
                        $.ajax({
                            url : '/settings/contract-witness/add',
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

                    $('#editContractWitnessForm').submit(function (e) {
                        e.preventDefault()
                        const form = $(this);
                        let formData = form.serialize();
                        let modal = $('#editContractWitness')
                        //alert(formData); return

                        modal.block({ message : loadingUI() })
                        $.ajax({
                            url : '/settings/contract-witness/update',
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

                    function deleteContractWitness(id) {
                        Swal.fire({
                            title: "Are you sure?",
                            text: "You won't be able to revert this action!",
                            icon: "question",
                            showCancelButton: true,
                            confirmButtonText: "Yes, Delete!",
                        }).then((result) => {
                            if (result.isConfirmed) {

                                $.blockUI({ message: loadingUI() });

                                $.ajax({
                                    url: `/settings/contract-witness/${id}/delete`,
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
