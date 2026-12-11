@include('system.pages.staff_header')
<div class="page-wrapper">
    <!--page-content-wrapper-->
    <div class="page-content-wrapper">
        <div class="page-content">
            <div class="container">
                <div class="card">
                    <div class="card-body">
                        <h3 class="mb-3">Edit Role: {{ $role->name }}</h3>
                        @if($role->type !== 'system')
                            @canPerm('roles.update')
                            <form method="post" action="{{ route('roles.update', $role) }}" class="mb-6">
                                @csrf @method('put')
                                <div class="flex gap-2">
                                    <input class="form-input" name="name" value="{{ old('name',$role->name) }}" required>
                                    <input class="form-input" name="slug" value="{{ old('slug',$role->slug) }}" required>
                                    <button class="btn">Update</button>
                                </div>
                            </form>
                            @endcanPerm
                        @endif
                    </div>
                </div>

                @canPerm('permissions.assign')
                <div class="card">
                    <div class="card-body">
                        <form method="post" action="{{ route('rbac.roles.sync-permissions',$role) }}">
                            @csrf

                            <div class="space-y-6">
                                @foreach($modules as $module)
                                    <div class="border p-2 m-3 rounded">
                                        <h5 class="font-semibold p-1 text-uppercase border-bottom bg-light">{{ $module->name }}</h5>

                                        {{-- module-level permissions (for single-menu modules as well) --}}
                                        @if($module->permissions->count())
                                            <div class="mb-3">
                                                <h6 class="text-sm text-gray-600 mb-1">Module Permissions</h6>
                                                <div class="grid md:grid-cols-3 gap-2">
                                                    @foreach($module->permissions as $perm)
                                                        <label class="flex items-center m-2">
                                                            <input type="checkbox" name="permission_ids[]"
                                                                   value="{{ $perm->id }}"
                                                                @checked($role->permissions->contains('id', $perm->id))>
                                                            <span>{{ $perm->name }}
                                                                {{--                                                                <small class="text-gray-500">({{ $perm->slug }})</small>--}}
                                                            </span>
                                                        </label>
                                                    @endforeach
                                                </div>
                                            </div>
                                        @endif

                                        {{-- submodule permissions --}}
                                        @foreach($module->subModules as $key => $sm)
                                            <div class="mb-3">
                                                <h6 class="text-sm font-medium text-uppercase">{{ $key+1 }}
                                                    . {{ $sm->name }}</h6>
                                                <div class="grid md:grid-cols-3 gap-2">
                                                    @foreach($sm->permissions as $perm)
                                                        <label class="flex items-center m-2">
                                                            <input type="checkbox" name="permission_ids[]"
                                                                   value="{{ $perm->id }}"
                                                                @checked($role->permissions->contains('id', $perm->id))>
                                                            <span>{{ $perm->name }}
                                                                {{--                                                                <small class="text-gray-500">({{ $perm->slug }})</small>--}}
                                                            </span>
                                                        </label>
                                                    @endforeach
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @endforeach
                            </div>

                            <button class="btn btn-success mt-4">Save Permissions</button>
                        </form>
                    </div>
                </div>
                @endcanPerm
            </div>
            <!--end page-content-wrapper-->
@include('system.pages.all_footer')
