<?php

namespace App\Http\Controllers;

use App\Support\PermissionCatalog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RoleController extends Controller
{
    public function index(): View
    {
        $roles = Role::with('permissions')
            ->withCount('users')
            ->orderBy('name')
            ->get();

        $modules = PermissionCatalog::modules();

        return view('roles.index', compact('roles', 'modules'));
    }

    public function create(): View
    {
        $modules = PermissionCatalog::modules();
        $existingPermissions = Permission::pluck('name')->all();

        return view('roles.create', compact('modules', 'existingPermissions'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:60', 'unique:roles,name'],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['string', 'exists:permissions,name'],
        ]);

        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $role = Role::create([
            'name' => trim($validated['name']),
            'guard_name' => 'web',
        ]);

        $role->syncPermissions($validated['permissions'] ?? []);

        return redirect()
            ->route('roles.index')
            ->with('success', "Role {$role->name} berhasil dibuat.");
    }

    public function edit(Role $role): View
    {
        $modules = PermissionCatalog::modules();
        $assigned = $role->permissions()->pluck('name')->all();

        return view('roles.edit', compact('role', 'modules', 'assigned'));
    }

    public function update(Request $request, Role $role): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:60', Rule::unique('roles', 'name')->ignore($role->id)],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['string', 'exists:permissions,name'],
        ]);

        if ($role->name === 'Admin' && $validated['name'] !== 'Admin') {
            return back()
                ->withInput()
                ->with('error', 'Nama role inti Admin tidak boleh diubah.');
        }

        $permissions = $validated['permissions'] ?? [];
        if ($role->name === 'Admin') {
            $permissions = array_values(array_unique(array_merge($permissions, ['role.view', 'role.update', 'user.view'])));
        }

        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $role->update(['name' => trim($validated['name'])]);
        $role->syncPermissions($permissions);

        return redirect()
            ->route('roles.index')
            ->with('success', "Permission untuk role {$role->name} berhasil diperbarui.");
    }

    public function destroy(Role $role): RedirectResponse
    {
        if (in_array($role->name, ['Admin', 'Kasir', 'Gudang', 'Owner'], true)) {
            return back()->with('error', "Role standar {$role->name} tidak dapat dihapus.");
        }

        if ($role->users()->exists()) {
            return back()->with('error', "Role {$role->name} masih digunakan oleh pengguna.");
        }

        $name = $role->name;
        $role->delete();
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        return redirect()
            ->route('roles.index')
            ->with('success', "Role {$name} berhasil dihapus.");
    }
}
