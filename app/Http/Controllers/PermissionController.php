<?php

namespace App\Http\Controllers;

use App\Models\Module;
use App\Models\Permission;
use App\Models\SubModule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PermissionController extends Controller
{
    public function index()
    {
        // show all permissions grouped by module/submodule
        $modules = Module::with(['permissions','subModules.permissions'])->orderBy('sort_order')->get();
        $permissions = Permission::with(['module','subModule'])->orderBy('slug')->get();

        return view('system.pages.rbac.permissions.index', compact('modules','permissions'));
    }

    public function create()
    {
        $modules = Module::with('subModules')->orderBy('sort_order')->get();
        return view('system.pages.rbac.permissions.create', compact('modules'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatePermission($request);

        $data['slug'] = $this->makeSlug($data);

        $permission = Permission::create($data);

        return redirect()->route('rbac.permissions.index')->with('success', 'Permission created.');
    }

    public function edit(Permission $permission)
    {
        $modules = Module::with('subModules')->orderBy('sort_order')->get();
        return view('system.pages.rbac.permissions.edit', compact('permission','modules'));
    }

    public function update(Request $request, Permission $permission): RedirectResponse
    {
        $data = $this->validatePermission($request, $permission->id);

        // preserve slug unless user wants to change; we regenerate for consistency
        $data['slug'] = $this->makeSlug($data);

        $permission->update($data);

        // Clear caches for roles/users who have changed permission? Not necessary here but
        // you may want to invalidate caches if slug changed and application relies on old slug.
        return redirect()->route('rbac.permissions.index')->with('success', 'Permission updated.');
    }

    public function destroy(Permission $permission): RedirectResponse
    {
        $permission->delete();
        return back()->with('success', 'Permission deleted.');
    }

    /**
     * Validate permission input and enforce XOR: exactly one of module_id OR sub_module_id must be provided.
     */
    protected function validatePermission(Request $request, $ignorePermissionId = null): array
    {
        $rules = [
            'name' => ['required','string','max:191'],
            'action' => ['required','string','max:50'],
            'target_type' => ['required','in:module,submodule'],
            'module_id' => ['nullable','integer','exists:modules,id'],
            'sub_module_id' => ['nullable','integer','exists:sub_modules,id'],
        ];

        $validated = $request->validate($rules);

        // enforce XOR: if target_type == module then module_id required and sub_module_id null, etc.
        if ($validated['target_type'] === 'module') {
            if (empty($validated['module_id'])) {
                abort(422, 'Module must be selected when target type is module.');
            }
            $validated['sub_module_id'] = null;
        } else { // submodule
            if (empty($validated['sub_module_id'])) {
                abort(422, 'Submodule must be selected when target type is submodule.');
            }
            $validated['module_id'] = null;
        }

        return $validated;
    }

    /**
     * Build a canonical slug for permission:
     * if sub_module -> {submodule}.{action}
     * else module -> {module-slug}.{action} or {module}.{action}
     */
    protected function makeSlug(array $data): string
    {
        if (!empty($data['sub_module_id'])) {
            $sm = SubModule::find($data['sub_module_id']);
            return Str::of($sm->slug)->append('.')->append($data['action'])->__toString();
        }

        $m = Module::find($data['module_id']);
        return Str::of($m->slug)->append('.')->append($data['action'])->__toString();
    }
}
