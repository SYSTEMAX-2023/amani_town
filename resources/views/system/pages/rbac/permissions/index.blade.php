@include('system.pages.staff_header')
<div class="page-wrapper">
    <!--page-content-wrapper-->
    <div class="page-content-wrapper">
        <div class="page-content">
            <div class="container">
                <div class="flex items-center justify-between mb-4">
                    <h1 class="text-xl font-semibold">Permissions</h1>
                    @canPerm('permissions.create')
                    <a href="{{ route('rbac.permissions.create') }}" class="btn">New Permission</a>
                    @endcanPerm
                </div>

                <div class="grid md:grid-cols-2 gap-4">
                    <div class="card p-4">
                        <h2 class="font-medium mb-2">All Permissions</h2>
                        <table class="w-full table-auto table-bordered">
                            <thead><tr><th>Slug</th><th>Name</th><th>Target</th><th>Action</th><th></th></tr></thead>
                            <tbody>
                            @foreach($permissions as $p)
                                <tr>
                                    <td class="px-2 py-1 text-sm">{{ $p->slug }}</td>
                                    <td class="px-2 py-1">{{ $p->name }}</td>
                                    <td class="px-2 py-1 text-sm">
                                        @if($p->subModule)
                                            Submodule: {{ $p->subModule->name }}
                                        @elseif($p->module)
                                            Module: {{ $p->module->name }}
                                        @else
                                            —
                                        @endif
                                    </td>
                                    <td class="px-2 py-1 text-sm">{{ $p->action }}</td>
                                    <td class="px-2 py-1 text-right">
                                        @canPerm('permissions.update')
                                        <a href="{{ route('rbac.permissions.edit', $p) }}" class="btn btn-sm">Edit</a>
                                        @endcanPerm
                                        @canPerm('permissions.delete')
                                        <form method="post" action="{{ route('rbac.permissions.destroy', $p) }}" class="inline" onsubmit="return confirm('Delete permission?')">
                                            @csrf @method('delete')
                                            <button class="btn btn-sm btn-danger">Delete</button>
                                        </form>
                                        @endcanPerm
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="card p-4">
                        <h2 class="font-medium mb-2">Modules & Submodules</h2>
                        @foreach($modules as $module)
                            <div class="mb-3 border p-3 rounded">
                                <div class="font-semibold text-uppercase">{{ $module->name }}</div>
                                @if($module->permissions->count())
                                    <div class="text-sm text-gray-600 mt-1">Module permissions:
                                        @foreach($module->permissions as $perm)
                                            <div class="ml-2 text-sm">{{ $perm->slug }} — {{ $perm->name }}</div>
                                        @endforeach
                                    </div>
                                @endif

                                @foreach($module->subModules as $key => $sm)
                                    <div class="mt-2 ml-3">
                                        <div class="text-sm font-medium">{{ $key+1 }}. {{$sm->name }}</div>
                                        @if($sm->permissions->count())
                                            @foreach($sm->permissions as $perm)
                                                <div class="ml-4 text-sm">{{ $perm->slug }} — {{ $perm->name }}</div>
                                            @endforeach
                                        @else
                                            <div class="ml-4 text-sm text-gray-500">No permissions</div>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
            <!--end page-content-wrapper-->
@section('scripts')

@endsection
@include('system.pages.all_footer')
