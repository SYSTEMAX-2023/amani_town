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
                            <li class="breadcrumb-item active" aria-current="page"> Social Links </li>
                        </ol>
                    </nav>
                </div>
            </div>
            <!--end breadcrumb-->

            <div class="card">
                <div class="card-header">
                    <h6>
                        List
                        @canPerm('social-links.create')
                        <a href="javascript:;" class="btn btn-sm btn-success bx-pull-right" data-bs-toggle="modal" data-bs-target="#addSocialLink">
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
                                <th>Social Network</th>
                                <th>Link</th>
                                <th>Show On Website</th>
                                <th>Action</th>
                            </tr>
                            </thead>
                            <tbody>
                            @if($socials->count())
                                @foreach($socials as $key => $social)
                                    <tr>
                                        <td>{{ $key + 1 }}</td>
                                        <td>{{ $social->slug }}</td>
                                        <td><a href="{{ $social->link }}" target="_blank">{{ $social->link }}</a> </td>
                                        <td>{{ $social->show_on_website ? 'Yes' : 'No' }}</td>
                                        <td>
                                            @canPerm('social-links.update')
                                            <a href="javascript:;" class="btn btn-sm btn-success" title="Edit" data-bs-toggle="modal" data-bs-id="{{$social->id}}" data-bs-target="#editSocialLink"><i class="bx bx-pencil"></i> Edit</a>
                                            @endcanPerm
                                            @canPerm('social-links.delete')
                                            <a href="javascript:;" class="btn btn-sm btn-danger" title="Delete" onclick="deleteSocialLink({{$social->id}})"><i class="bx bx-trash"></i> Delete</a>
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

            <div class="modal fade" id="addSocialLink" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog  modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Add Social Link </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form id="socialLinkForm" method="post">
                            @csrf
                            <div class="modal-body">
                                <div class="row g-2">
                                    <div class="col-md-6">
                                        <label for="slug" class="form-label">Social Network</label>
                                        <select name="slug" id="slug" class="form-select" required>
                                            <option value="" selected disabled>-- select option --</option>
                                            <option value="instagram">instagram</option>
                                            <option value="facebook">facebook</option>
                                            <option value="youtube">youtube</option>
                                            <option value="x">x</option>
                                            <option value="whatsapp">whatsapp</option>
                                            <option value="thread">thread</option>
                                            <option value="google">google</option>
                                            <option value="linkedin">linkedin</option>
                                            <option value="tiktok">tiktok</option>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="slug" class="form-label">Show On Website</label>
                                        <select name="show_on_website" id="slug" class="form-select" required>
                                            <option value="1">Yes</option>
                                            <option value="0">No</option>
                                        </select>
                                    </div>
                                    <div class="col-md-12">
                                        <label for="link" class="form-label">Paste your link</label>
                                        <input type="text" class="form-control" name="link" id="link" placeholder="Enter link" required>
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
            <div class="modal fade" id="editSocialLink" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog  modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Edit Link</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form id="editSocialLinkForm" method="post">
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
            @section('scripts')
                <script>
                    $('#addSocialLink').on('show.bs.modal', function () {
                        //alert('shown')
                        $('#socialLinkForm').trigger('reset')
                    })

                    $('#editSocialLink').on('show.bs.modal', function (e) {
                        let modal = $(this)
                        modal.find('.modal-body').html(loadingUI());
                        let button = $(e.relatedTarget);
                        let id = button.data('bs-id');
                        //alert(id); return
                        let url = `{{ route('socials.show', ':id') }}`.replace(':id', id);
                        modal.find('.modal-body').load(url);
                    })

                    $('#socialLinkForm').submit(function (e) {
                        e.preventDefault()
                        const form = $(this);
                        let formData = form.serialize();
                        let modal = $('#addSocialLink')
                        //alert(formData); return
                        modal.block({ message : loadingUI() })
                        $.ajax({
                            url : '{{ route('socials.store') }}',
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

                    function deleteSocialLink(social) {
                        Swal.fire({
                            title: "Are you sure?",
                            text: "You won't be able to revert this action!",
                            icon: "question",
                            showCancelButton: true,
                            confirmButtonText: "Yes, Delete!",
                        }).then((result) => {
                            if (result.isConfirmed) {
                                let url = `{{ route('socials.destroy', ':id') }}`.replace(':id', social);
                                $.blockUI({ message: loadingUI() });

                                $.ajax({
                                    url: url,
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
