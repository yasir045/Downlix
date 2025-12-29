<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleController extends Controller
{
    public function index() {
        $roles = Role::all();
        return view('admin.roles.index', compact('roles'));
    }

    public function create() {
    $permissions = Permission::all();
    return view('admin.roles.create', compact('permissions'));
}

public function edit($id) {
    $role = Role::findOrFail($id);
    $permissions = Permission::all();
    return view('admin.roles.create', compact('role', 'permissions'));
}

public function store(Request $request) {
    $request->validate([
        'name' => 'required|unique:roles,name',
        'permissions' => 'nullable|array',
    ]);
    $role = Role::create(['name' => $request->name]);
    if($request->permissions) {
        $role->syncPermissions($request->permissions);
    }
    return redirect()->route('roles.index')->with('success','Role created successfully!');
}

public function update(Request $request, $id) {
        $role = Role::findOrFail($id);

        $request->validate([
            'name' => 'required|unique:roles,name,' . $id,
            'permissions' => 'nullable|array',
        ]);

        $role->update(['name' => $request->name]);

        // Sync using IDs
        $permissions = $request->permissions ? Permission::whereIn('id', $request->permissions)->get() : [];
        $role->syncPermissions($permissions);

        return redirect()->route('roles.index')->with('success', 'Role updated successfully!');
    }


    public function destroy($id) {
        $role = Role::findOrFail($id);
        $role->delete();
        return redirect()->route('roles.index')->with('success', 'Role deleted successfully');
    }

    // ---------------- Assign Permissions ----------------
    public function assignPermissionForm($id) {
    $role = Role::findOrFail($id);
    $permissions = Permission::all();
    $rolePermissions = $role->permissions->pluck('id')->toArray(); // IDs
    return view('admin.roles.assign', compact('role','permissions','rolePermissions'));
}

// Assign Permissions Store
public function assignPermissionStore(Request $request, $id) {
    $role = Role::findOrFail($id);

    $request->validate([
        'permissions' => 'required|array'
    ]);

    // Use IDs to fetch permissions and sync
    $permissions = Permission::whereIn('id', $request->permissions)->get();
    $role->syncPermissions($permissions);

    return redirect()->route('roles.index')->with('success', 'Permissions assigned successfully');
}
}
