@include('system.pages.staff_header')
<div class="page-wrapper">
    <!--page-content-wrapper-->
    <div class="page-content-wrapper">
        <div class="page-content">
            <!--breadcrumb-->
            <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
                <div class="breadcrumb-title pe-3">User Management</div>
                <div class="ps-3">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb mb-0 p-0">
                            <li class="breadcrumb-item active" aria-current="page">Users</li>
                        </ol>
                    </nav>
                </div>
                <div class="ms-auto">
                    <div class="btn-group gap-2">
                        @canPerm('users.create')
                        <a href="javascript:;" data-bs-toggle="modal" data-bs-target="#newUserModal" class="btn btn-success rounded"><i class="bx bx-plus me-2"></i>New User </a>
                        @endcanPerm
                    </div>
                </div>
            </div>
            <!--end breadcrumb-->

            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="data-table" class="table table-striped table-bordered" style="width:100%">
                            <thead>
                            <tr class="text-uppercase">
                                <th>SN</th>
                                <th>Name</th>
                                <th>Phone</th>
                                <th>Role</th>
                                <th>Action</th>
                            </tr>
                            </thead>
                            <tbody>
                            @if($users->count())
                                @foreach($users as $key => $user)
                                    <tr class="text-uppercase">
                                        <td>{{ $key+1 }}</td>
                                        <td>{{ $user?->fname.' '.$user?->lname }}</td>
                                        <td>{{ $user?->phone }}</td>
                                        <td>{{ $user?->role?->name }}</td>
                                        <td>
                                            @canPerm('users.update')
                                            <a href="javascript:;" data-bs-toggle="modal" data-bs-target="#editUserModal" data-bs-id="{{ $user?->id }}" class="btn btn-sm btn-outline-success" title="Edit"><i class="bx bx-edit"></i></a>
                                            @endcanPerm
                                            @canPerm('users.delete')
                                            <a href="javascript:;" class="btn btn-sm btn-outline-danger" onclick="deleteUser({{ $user?->id }})" title="Delete"><i class="bx bx-trash"></i></a>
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

            <!-- Register User Modal -->
            <div class="modal fade" id="newUserModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-scrollable">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Register New User</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form id="storeUserForm" method="POST">
                            <div class="modal-body">
                                <div class="row g-2">
                                    <div class="col-6 mb-3">
                                        <label for="fname" class="form-label">First Name <code>**</code></label>
                                        <input name="fname" type="text" id="fname" class="form-control" required>
                                    </div>
                                    <div class="col-6 mb-3">
                                        <label for="lname" class="form-label">Last Name <code>**</code></label>
                                        <input name="lname" type="text" id="lname" class="form-control" required>
                                    </div>
                                    <div class="col-6 mb-3">
                                        <label for="email" class="form-label">Email <code>**</code></label>
                                        <input name="email" type="email" id="email" class="form-control" required>
                                    </div>
                                    <div class="col-6 mb-3">
                                        <label for="phone" class="form-label">Phone <code>**</code></label>
                                        <input name="phone" type="tel" id="phone" class="form-control" placeholder="eg 07xxxxxxxx" required>
                                    </div>
                                    <div class="col-12 mb-3">
                                        <label for="role_id" class="form-label">Role <code>**</code></label>
                                        <select name="role_id" id="role_id" class="form-control single-select role_id" required>
                                            <option value="">-- select role --</option>
                                            @if($roles->count())
                                                @foreach($roles as $role)
                                                    <option value="{{ $role->id }}">{{ $role?->name }}</option>
                                                @endforeach
                                            @endif
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                <button type="submit" class="btn btn-primary">Register</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Edit User Modal -->
            <div class="modal fade" id="editUserModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-scrollable">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="exampleModalLabel">Edit User</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form id="editUserForm" method="POST">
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
                        //On Submit register user form
                        $('#storeUserForm').on('submit', function(e) {
                            e.preventDefault();
                            const form = $(this);
                            const modal = $('#newUserModal')
                            let formData = form.serialize();
                            modal.block({ message : loadingUI() });
                            $.ajax({
                                url: '{{ route('users.store') }}',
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

                        // On show edit user modal
                        $('#editUserModal').on('shown.bs.modal', function(event){
                            const modal = $(this);
                            modal.find('.modal-body').html(loadingUI());
                            const button = $(event.relatedTarget);
                            const id = button.data('bs-id');
                            const url = `{{ route('users.edit', ':user') }}`.replace(':user', id);

                            // load partial and then init select2 + bindings
                            modal.find('.modal-body').load(url, function(response, status, xhr) {
                                if (status === 'error') {
                                    modal.find('.modal-body').html('<div class="text-danger">Failed to load edit form.</div>');
                                    return;
                                }

                                // After content inserted -> prepare select2 & event handlers inside modal
                                initSelect2ForModal(modal);
                            });
                        });

                        // Listen submit on the edit form
                        $(document).on('submit', '#editUserForm', function(e){
                            e.preventDefault();

                            const $form = $(this);
                            const $modal = $('#editUserModal');

                            let userId = $form.find('#editingUserId').val() || $form.data('user_id');

                            if (!userId) {
                                notifyError('User not found.');
                                return;
                            }

                            // Build the update URL from route pattern.
                            // Replace ':user' with the id. This string should be rendered server-side once.
                            let urlTemplate = '{{ route("users.update", ":user") }}';
                            let url = urlTemplate.replace(':user', userId);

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
                                        notifyError(res.message || 'Failed to update user.');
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

                    function deleteUser(user) {
                        Swal.fire({
                            title: "Are you sure?",
                            text: "You won't be able to revert this action!",
                            icon: "question",
                            showCancelButton: true,
                            confirmButtonText: "Yes, Delete!",
                        }).then((result) => {
                            if (result.isConfirmed) {
                                let url = `{{ route('users.destroy', ':user') }}`.replace(':user', user);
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
