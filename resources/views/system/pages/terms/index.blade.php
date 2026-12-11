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
                            <li class="breadcrumb-item active" aria-current="page"> Terms & Offers </li>
                        </ol>
                    </nav>
                </div>
            </div>
            <!--end breadcrumb-->

            <div class="card">
                <div class="card-header">
                    <h6>
                        List
                        @canPerm('terms.create')
                        <a href="javascript:;" class="btn btn-sm btn-success bx-pull-right" data-bs-toggle="modal" data-bs-target="#addTerms">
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
                                <th>Document Title</th>
                                <th>Attachment</th>
                                <th>Action</th>
                            </tr>
                            </thead>
                            <tbody>
                            @if($terms->count())
                                @foreach($terms as $key => $term)
                                    <tr>
                                        <td>{{ $key + 1 }}</td>
                                        <td>{{ $term->type === 'term' ? 'TERMS OF SERVICE' : 'SERVICES OFFERED' }}</td>
                                        <td><a href="javascript:;" data-bs-toggle="modal" data-bs-target="#termPreviewModal" data-bs-id="{{$term->id}}">Preview</a> </td>
                                        <td>
{{--                                            @canPerm('terms.update')--}}
{{--                                            <a href="javascript:;" class="btn btn-sm btn-success" title="Edit" data-bs-toggle="modal" data-bs-id="{{$term->id}}" data-bs-target="#editTerms"><i class="bx bx-pencil"></i> Edit</a>--}}
{{--                                            @endcanPerm--}}
                                            @canPerm('terms.delete')
                                            <a href="javascript:;" class="btn btn-sm btn-danger" title="Delete" onclick="deleteTerm({{$term->id}})"><i class="bx bx-trash"></i> Delete</a>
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

            <div class="modal fade" id="addTerms" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog  modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Add Terms/Offers </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form id="termsForm" method="post" enctype="multipart/form-data">
                            <div class="modal-body">
                                <div class="row g-2">
                                    <div class="col-md-6">
                                        <label for="slug" class="form-label">Document type</label>
                                        <select name="type" id="type" class="form-select" required>
                                            <option value="" selected disabled>-- select option --</option>
                                            <option value="term">Terms of Service</option>
                                            <option value="offer">Services Offered</option>
                                        </select>
                                    </div>
                                    <div class="col-md-12">
                                        <label for="link" class="form-label">Document (.pdf)</label>
                                        <input type="file" class="form-control" name="file" id="file" accept=".pdf" required>
                                    </div>
                                </div>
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

            <div class="modal fade" id="editTerms" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog  modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Edit Terms/Offers</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form id="editTermsForm" method="post">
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

            <div class="modal fade" id="termPreviewModal" tabindex="-1" aria-hidden="true" style="z-index: 9999">
                <div class="modal-dialog modal-xl modal-dialog-centered" style="max-width:1100px;">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="termPreviewModalLabel">Preview <label id="previewLabel"></label></h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>

                        <div class="modal-body" id="termPreviewModalBody" style="min-height:70vh">
                            <div class="text-center py-6">Loading preview…</div>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        </div>
                    </div>
                </div>
            </div>
            @section('scripts')
                <script>
                    $('#addTerms').on('show.bs.modal', function () {
                        $('#termsForm').trigger('reset')
                    })

                    $('#editTerms').on('show.bs.modal', function (e) {
                        let modal = $(this)
                        modal.find('.modal-body').html(loadingUI());
                        let button = $(e.relatedTarget);
                        let id = button.data('bs-id');
                        //alert(id); return
                        let url = `{{ route('terms.show', ':id') }}`.replace(':id', id);
                        modal.find('.modal-body').load(url);
                    })

                    $('#termsForm').submit(function (e) {
                        e.preventDefault()
                        let formData = new FormData(this);
                        let modal = $('#addTerms');
                        //alert(formData); return
                        modal.block({ message : loadingUI() })
                        $.ajax({
                            url : '{{ route('terms.store') }}',
                            method: 'POST',
                            dataType: 'json',
                            headers: {
                                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                            },
                            processData: false,
                            contentType: false,
                            data: formData,
                            success: function (res) {
                                if (res.status === 'success') {
                                    notifySuccess(res.message);
                                    modal.modal('hide');
                                    setTimeout(() => window.location.reload(), 800); // quick fallback
                                } else {
                                    notifyError(res.message || 'Failed to update.');
                                }
                            },
                            error: function (xhr) {
                                if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                                    // display first validation error
                                    const errors = xhr.responseJSON.errors;
                                    const first = Object.values(errors)[0][0];
                                    notifyError(first);
                                } else {
                                    notifyError(xhr.responseJSON?.message || 'Server error: '+xhr.status);
                                }
                            },
                            complete: function () {
                                modal.unblock();
                            }
                        })
                    })

                    $('#editSocialLinkForm').submit(function (e) {
                        e.preventDefault()
                        const form = $(this);
                        let formData = form.serialize();
                        let modal = $('#editSocialLink')
                        let social = $('input[name="social"]').val();
                        //alert(formData); return
                        let url = `{{ route('socials.update', ':id') }}`.replace(':id', social);

                        modal.block({ message : loadingUI() })
                        $.ajax({
                            url : url,
                            type : 'PATCH',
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

                    function deleteTerm(term) {
                        Swal.fire({
                            title: "Are you sure?",
                            text: "You won't be able to revert this action!",
                            icon: "question",
                            showCancelButton: true,
                            confirmButtonText: "Yes, Delete!",
                        }).then((result) => {
                            if (result.isConfirmed) {
                                let url = `{{ route('terms.destroy', ':id') }}`.replace(':id', term);
                                $.blockUI({ message: loadingUI() });

                                $.ajax({
                                    url: url,
                                    method: 'DELETE',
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
