<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Permission;
use App\Models\Role;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    public function index()
    {
        $roles = Role::withCount(['employees', 'permissions'])->orderBy('hierarchy_level')->get();

        return view('admin.roles.index', compact('roles'));
    }

    public function edit(Role $role)
    {
        $permissions = Permission::orderBy('module')->orderBy('code')->get()->groupBy('module');
        $assignedIds = $role->permissions()->pluck('permissions.id')->toArray();

        return view('admin.roles.edit', compact('role', 'permissions', 'assignedIds'));
    }

    public function update(Request $request, Role $role)
    {
        $validated = $request->validate([
            'name'            => 'required|string|max:80',
            'hierarchy_level' => 'required|integer|min:1|max:99',
            'description'     => 'nullable|string',
            'permissions'     => 'array',
            'permissions.*'   => 'exists:permissions,id',
        ]);

        $role->update([
            'name'            => $validated['name'],
            'hierarchy_level' => $validated['hierarchy_level'],
            'description'     => $validated['description'] ?? null,
        ]);

        $role->permissions()->sync($validated['permissions'] ?? []);

        return redirect()->route('admin.roles.index')->with('status', 'Role no permissaun update ho susesu.');
    }
}
