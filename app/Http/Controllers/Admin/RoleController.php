<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Permission;
use App\Models\Role;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class RoleController extends Controller
{
    public function index()
    {
        return view('admin.roles.index', ['roles' => Role::withCount(['users', 'permissions'])->orderBy('id')->get(), 'breadcrumbs' => ['Users & Roles' => route('admin.users.index'), 'Roles' => null]]);
    }

    public function create()
    {
        return view('admin.roles.form', ['role' => null, 'groups' => Permission::orderBy('group')->orderBy('id')->get()->groupBy('group'), 'breadcrumbs' => ['Roles' => route('admin.roles.index'), 'New role' => null]]);
    }

    public function store(Request $r)
    {
        $d = $r->validate(['name' => ['required', 'string', 'max:60', 'unique:roles,name'], 'description' => ['nullable', 'string', 'max:255'],
            'permissions' => ['array'], 'permissions.*' => ['integer', 'exists:permissions,id']]);
        $slug = Str::slug($d['name']);
        for ($i = 2; Role::where('slug', $slug)->exists(); $i++) {
            $slug = Str::slug($d['name']) . "-{$i}";
        }
        $role = Role::create(['name' => $d['name'], 'slug' => $slug, 'description' => $d['description'] ?? null, 'is_system' => false]);
        $role->permissions()->sync($d['permissions'] ?? []);
        ActivityLogger::log('role.created', $role, "Created role {$role->name}", ['permissions' => $role->permissions()->pluck('slug')->all()]);

        return redirect()->route('admin.roles.index')->with('success', 'Role created.');
    }

    public function edit(Role $role)
    {
        return view('admin.roles.form', ['role' => $role, 'groups' => Permission::orderBy('group')->orderBy('id')->get()->groupBy('group'), 'granted' => $role->permissions()->pluck('permissions.id')->all(),
            'breadcrumbs' => ['Roles' => route('admin.roles.index'), $role->name => null]]);
    }

    public function update(Request $r, Role $role)
    {
        abort_if($role->slug === 'super-admin', 403, 'The Super Administrator role always has full access.');
        $d = $r->validate(['name' => ['required', 'string', 'max:60', 'unique:roles,name,' . $role->id], 'description' => ['nullable', 'string', 'max:255'],
            'permissions' => ['array'], 'permissions.*' => ['integer', 'exists:permissions,id']]);
        $before = $role->permissions()->pluck('slug')->all();
        $role->update(['name' => $d['name'], 'description' => $d['description'] ?? null]);
        $role->permissions()->sync($d['permissions'] ?? []);
        $after = $role->permissions()->pluck('slug')->all();
        ActivityLogger::log('role.permissions_changed', $role, "Updated role {$role->name}", ['added' => array_values(array_diff($after, $before)), 'removed' => array_values(array_diff($before, $after))]);

        return redirect()->route('admin.roles.index')->with('success', 'Role saved.');
    }

    public function destroy(Role $role)
    {
        if ($role->is_system || $role->users()->exists()) {
            return back()->with('error', $role->is_system ? 'Built-in roles cannot be deleted.' : 'This role is still assigned to users.');
        }
        $name = $role->name;
        $role->delete();
        ActivityLogger::log('role.deleted', null, "Deleted role {$name}");

        return redirect()->route('admin.roles.index')->with('success', 'Role deleted.');
    }
}
