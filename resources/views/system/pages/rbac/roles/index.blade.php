@include('system.pages.staff_header')
<div class="page-wrapper">
    <!--page-content-wrapper-->
    <div class="page-content-wrapper">
        <div class="page-content">
            <div class="container">
                <h3 class="mb-3">Roles & Permission</h3>

                <div class="grid md:grid-cols-2 gap-6">
                    <div class="card p-4">
                        <h4 class="text-lg font-semibold mb-2">Roles</h4>
                        <ul class="space-y-1">
                            @foreach($roles as $role)
                                <li class="flex items-center justify-between">
                                    <span>{{ $role->name }} <small class="text-gray-500">({{ $role->users_count }} users)</small></span>
                                    <a class="btn btn-sm btn-link" href="{{ route('roles.edit',$role) }}">Permissions</a>
                                </li>
                            @endforeach
                        </ul>

                        <form class="mt-4" method="post" action="{{ route('roles.store') }}">
                            @csrf
                            <div class="flex gap-2">
                                <input name="name" class="form-input" placeholder="Role name" required>
                                <input name="slug" class="form-input" placeholder="slug" required>
                                <button class="btn">Add</button>
                            </div>
                            @error('name')<p class="text-red-600">{{ $message }}</p>@enderror
                            @error('slug')<p class="text-red-600">{{ $message }}</p>@enderror
                        </form>
                    </div>

                    <div class="card p-4">
                        <h4 class="text-lg font-semibold mb-2">Assign Role to User</h4>
                        <form method="post" id="assignRoleForm">
                            @csrf
                            <div class="mb-2">
                                <select class="form-select" name="user_id" id="userId" required>
                                    <option value="">— Select User —</option>
                                    @foreach($users as $u)
                                        <option value="{{ $u->id }}">{{ $u->fname.' '.$u->lname }} ({{ $u->email }})</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <select name="role_id" class="form-select" required>
                                    <option value="">— Select Role —</option>
                                    @foreach($roles as $role)
                                        <option value="{{ $role->id }}">{{ $role->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <button class="btn mt-3">Save</button>
                        </form>
                    </div>
                </div>
            </div>
            @section('scripts')
                <script>
                    $('#assignRoleForm').on('submit', function (e) {
                        e.preventDefault();
                        const $form = $(this);
                        let userId = $form.find('#userId').val();
                        //alert(user)
                        let urlTemplate = '{{ route("rbac.users.assign-role", ":user") }}';
                        let url = urlTemplate.replace(':user', userId);

                        if (!userId) {
                            notifyError('User not found.');
                            return;
                        }

                        // Serialize form data
                        let formData = $form.serialize();

                        $.blockUI({ message : loadingUI() })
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
                                $.unblockUI();
                            }
                        });
                    })
                </script>
            @endsection
@include('system.pages.all_footer')
