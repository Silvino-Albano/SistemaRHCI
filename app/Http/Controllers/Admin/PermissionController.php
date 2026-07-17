<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Permission;
use Illuminate\Http\Request;

class PermissionController extends Controller
{
    public function index()
    {
        $permissions = Permission::orderBy('module')->orderBy('code')->get()->groupBy('module');

        return view('admin.permissions.index', compact('permissions'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code'        => 'required|string|max:60|unique:permissions,code',
            'module'      => 'required|string|max:40',
            'description' => 'nullable|string',
        ]);

        Permission::create($validated);

        return back()->with('status', 'Permissaun foun kria ona. Favor asosia ba role iha pájina Role.');
    }

    public function destroy(Permission $permission)
    {
        $permission->delete();

        return back()->with('status', 'Permissaun hasai ona.');
    }
}
