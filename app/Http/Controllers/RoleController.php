<?php

namespace App\Http\Controllers;

use App\Models\Module;
use App\Models\Role;
use App\Models\User;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\Response;

class RoleController extends Controller
{
    public function index()
    {
        return view('system.pages.rbac.roles.index', [
            'roles' => Role::withCount('users')->where('slug', '!=', 'super-admin')->orderBy('name')->get(),
            'users' => User::orderBy('fname')->where('id', '!=', '1')->where('user_type','staff')->get(),
        ]);
    }

    public function create()
    {
        return view('system.pages.rbac.roles.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required','string','max:100'],
            'slug' => ['required','string','max:100','unique:roles,slug'],
        ]);

        Role::create($data);
        return back()->with('success', 'Role created.');
    }

    public function edit(Role $role)
    {
        $modules = Module::with(['subModules.permissions', 'permissions'])->orderBy('sort_order')->get();
        $role->load('permissions');

        return view('system.pages.rbac.roles.edit', compact('role','modules'));
    }

    public function update(Request $request, Role $role): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required','string','max:100'],
            'slug' => ['required','string','max:100', Rule::unique('roles','slug')->ignore($role->id)],
        ]);

        $role->update($data);
        return back()->with('success', 'Role updated.');
    }

    public function destroy(Role $role): RedirectResponse
    {
        $role->delete();
        return back()->with('success', 'Role deleted.');
    }

    public function syncPermissions(Request $request, Role $role): RedirectResponse
    {
        $ids = $request->validate([
            'permission_ids' => ['array'],
            'permission_ids.*' => ['integer','exists:permissions,id'],
        ])['permission_ids'] ?? [];

        $role->permissions()->sync($ids);

        // Clear caches for users with this role
        $role->load('users');
        foreach ($role->users as $user) {
            $user->clearPermissionCache();
        }

        return back()->with('success', 'Permissions updated for role.');
    }

    public function assignUserRole(Request $request, User $user): ?JsonResponse
    {
        $data = $request->validate([
            'role_id' => ['nullable','integer','exists:roles,id'],
        ]);

        try {
            $user->role_id = $data['role_id'] ?? null;
            $user->save();

            // clear the user's permission cache
            $user->clearPermissionCache();

            return response()->json(['status' => 'success', 'message' => 'User role assigned.'], Response::HTTP_OK);
        }
        catch (Exception $e) {
            return response()->json(['status' => 'error', 'message' => 'Operation failed: '.$e->getMessage()], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function syncUserRoles(Request $request, User $user): RedirectResponse
    {
        $ids = $request->validate([
            'role_ids' => ['array'],
            'role_ids.*' => ['integer','exists:roles,id'],
        ])['role_ids'] ?? [];

        $user->roles()->sync($ids);
        $user->clearPermissionCache();

        return back()->with('success', 'Roles updated for user.');
    }
}
