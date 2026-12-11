@include('system.pages.staff_header')
<div class="page-wrapper">
    <!--page-content-wrapper-->
    <div class="page-content-wrapper">
        <div class="page-content">
            <!--breadcrumb-->
            <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
                <div class="breadcrumb-title pe-3">Module Management</div>
                <div class="ps-3">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 p-0">
                            <li class="breadcrumb-item active" aria-current="page">Submodules</li>
                        </ol>
                    </nav>
                </div>
                <div class="ms-auto">
                    <div class="btn-group gap-2">
                        <a href="javascript:;" data-bs-toggle="modal" data-bs-target="#newSubmoduleModal" class="btn btn-success rounded"><i class="bx bx-plus me-2"></i>Add New </a>
                    </div>
                </div>
            </div>
            <!--end breadcrumb-->

            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="data-table" class="table table-striped table-bordered" style="width:100%">
                            <thead>
                            <tr>
                                <th>SN</th>
                                <th>Name</th>
                                <th>Slug</th>
                                <th>Sort Order</th>
                                <th>Module</th>
                                <th>Action</th>
                            </tr>
                            </thead>
                            <tbody>
                            @if($submodules->count())
                                @foreach($submodules as $key => $submodule)
                                    <tr>
                                        <td>{{ $key+1 }}</td>
                                        <td>{{ $submodule?->name }}</td>
                                        <td>{{ $submodule?->slug }}</td>
                                        <td>{{ $submodule?->sort_order }}</td>
                                        <td>{{ $submodule?->module?->name }}</td>
                                        <td>
                                            <a href="javascript:;" data-bs-toggle="modal" data-bs-target="#editSubmoduleModal" data-bs-id="{{ $submodule?->id }}" class="btn btn-sm btn-outline-success" title="Edit"><i class="bx bx-edit"></i></a>
                                            <a href="javascript:;" class="btn btn-sm btn-outline-danger" onclick="deleteSubmodule({{ $submodule?->id }})" title="Delete"><i class="bx bx-trash"></i></a>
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

            <!-- Register Submodule Modal -->
            <div class="modal fade" id="newSubmoduleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-scrollable">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Register Submodule</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form id="storeSubmoduleForm" method="POST">
                            <div class="modal-body">
                                <div class="row g-2">
                                    <div class="col-4 mb-3">
                                        <label for="name" class="form-label">Submodule Name <code>**</code></label>
                                        <input name="name" type="text" id="name" class="form-control" required>
                                    </div>
                                    <div class="col-4 mb-3">
                                        <label for="slug" class="form-label">Slug <code>**</code></label>
                                        <input name="slug" type="text" id="slug" class="form-control" required>
                                    </div>
                                    <div class="col-4 mb-3">
                                        <label for="sort_order" class="form-label">Sort Order</label>
                                        <input name="sort_order" type="number" id="sort_order" min="0" value="1" class="form-control" required>
                                    </div>
                                    <div class="col-12 mb-3">
                                        <label for="module_id" class="form-label">Module</label>
                                        <select name="module_id" class="form-control single-select" id="module_id">
                                            <option value="">--Select Module--</option>
                                            @if($modules->count())
                                                @foreach($modules as $module)
                                                    <option value="{{ $module->id }}">{{ $module->name }}</option>
                                                @endforeach
                                            @endif
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-primary">Submit</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Edit Submodule Modal -->
            <div class="modal fade" id="editSubmoduleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-scrollable">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Edit Submodule</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form id="editSubmoduleForm" method="POST">
                            @method('PUT')
                            <div class="modal-body">

                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-primary">Save Changes</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <!--end page-content-wrapper-->
@section('scripts')
                <script>
                    $(function() {
                        //On Submit register submodule form
                        $('#storeSubmoduleForm').on('submit', function(e) {
                            e.preventDefault();
                            const form = $(this);
                            const modal = $('#newSubmoduleModal')
                            let formData = form.serialize();
                            modal.block({ message : loadingUI() });
                            $.ajax({
                                url: '{{ route('submodules.store') }}',
                                type: 'post',
                                headers: {
                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                                },
                                credentials: 'same-origin',
                                dataType: 'json',
                                data: formData,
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
                                    modal.unblock();
                                }
                            })
                        });

                        // helper to init select2 for any selects inside modal
                        function initSelect2ForModal($modal) {
                            // ensure select2 plugin is available
                            if (typeof $.fn.select2 === 'function') {
                                // initialize selects with class single-select inside this modal
                                $modal.find('.single-select').each(function () {
                                    // destroy if previously initialized
                                    if ($(this).hasClass('select2-hidden-accessible')) {
                                        $(this).select2('destroy');
                                    }
                                    $(this).select2({
                                        width: '100%',
                                        dropdownParent: $modal // ensures dropdown is within modal
                                    });
                                });
                            }
                        }

                        // call to rebind edit handlers after loading modal content
                        function prepareEditModalBindings($modal) {
                            // init select2
                            initSelect2ForModal($modal);
                        }

                        // On show edit module modal
                        $('#editSubmoduleModal').on('shown.bs.modal', function(event){
                            const modal = $(this);
                            modal.find('.modal-body').html(loadingUI());
                            const button = $(event.relatedTarget);
                            const id = button.data('bs-id');
                            const url = `{{ route('submodules.edit', ':submodule') }}`.replace(':submodule', id);

                            // load partial and then init select2 + bindings
                            modal.find('.modal-body').load(url, function(response, status, xhr) {
                                if (status === 'error') {
                                    modal.find('.modal-body').html('<div class="text-danger">Failed to load edit form.</div>');
                                    return;
                                }

                                // After content inserted -> prepare select2 & event handlers inside modal
                                prepareEditModalBindings(modal);
                            });
                        });

                        // Listen submit on the edit form
                        $(document).on('submit', '#editSubmoduleForm', function(e){
                            e.preventDefault();

                            const $form = $(this);
                            const $modal = $('#editSubmoduleModal');
                            // The facility id must be available — either as a hidden input or you can parse from data attr.
                            // We'll support both patterns:
                            let submoduleId = $form.find('#editingSubmoduleId').val() || $form.data('submodule_id');

                            if (!submoduleId) {
                                notifyError('Missing module id.');
                                return;
                            }

                            // Build the update URL from route pattern.
                            // Replace ':submodule' with the id. This string should be rendered server-side once.
                            let urlTemplate = '{{ route("submodules.update", ":submodule") }}';
                            let url = urlTemplate.replace(':submodule', submoduleId);

                            // ensure we include the _method (PATCH) for Laravel routing if the form isn't using method spoofing:
                            if ($form.find('input[name="_method"]').length === 0) {
                                $form.append('<input type="hidden" name="_method" value="PUT">');
                            }

                            // Serialize form data
                            let formData = $form.serialize();

                            // Block UI while request runs
                            $modal.block({ message: loadingUI() });

                            $.ajax({
                                url: url,
                                method: 'POST',
                                data: formData,
                                dataType: 'json',
                                headers: {
                                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                                },
                                success: function (res) {
                                    if (res.status === 'success') {
                                        notifySuccess(res.message);
                                        $modal.modal('hide');
                                        setTimeout(() => window.location.reload(), 500); // quick fallback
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
                                    $modal.unblock();
                                }
                            });
                        });

                    });

                    function deleteSubmodule(submodule) {
                        Swal.fire({
                            title: "Are you sure?",
                            text: "You won't be able to revert this action!",
                            icon: "question",
                            showCancelButton: true,
                            confirmButtonText: "Yes, Delete!",
                        }).then((result) => {
                            if (result.isConfirmed) {
                                let url = `{{ route('submodules.destroy', ':submodule') }}`.replace(':submodule', submodule);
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
