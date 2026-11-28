<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

class UserController extends Controller
{
    public function index(Request $r)
    {
        $users = User::with('role')->when($r->filled('q'), function ($q) use ($r) {
            $t = '%' . addcslashes($r->string('q'), '%_\\') . '%';
            $q->where(fn ($q) => $q->where('name', 'like', $t)->orWhere('email', 'like', $t));
        })->when($r->filled('role'), fn ($q) => $q->where('role_id', $r->integer('role')))->orderBy('name')->paginate(15)->withQueryString();

        return view('admin.users.index', ['users' => $users, 'roles' => Role::orderBy('name')->get(), 'breadcrumbs' => ['Users & Roles' => null]]);
    }

    public function create()
    {
        return view('admin.users.form', ['user' => null, 'roles' => $this->assignableRoles(), 'breadcrumbs' => ['Users & Roles' => route('admin.users.index'), 'New user' => null]]);
    }

    /** Only Super Administrators may hand out (or touch) the Super Administrator role. */
    private function assignableRoles()
    {
        return Role::orderBy('name')->get()->when(! auth()->user()->isSuperAdmin(), fn ($c) => $c->reject(fn ($r) => $r->slug === 'super-admin'));
    }

    private function lastSuperAdmin(User $u): bool
    {
        return $u->isSuperAdmin() && $u->is_active
            && ! User::where('id', '!=', $u->id)->where('is_active', true)->whereHas('role', fn ($q) => $q->where('slug', 'super-admin'))->exists();
    }

    private function guardTarget(Request $r, User $u): void
    {
        abort_if($u->isSuperAdmin() && ! $r->user()->isSuperAdmin(), 403, 'Only a Super Administrator can change a Super Administrator.');
    }

    public function store(Request $r)
    {
        $d = $r->validate(['name' => ['required', 'string', 'max:120'], 'email' => ['required', 'email', 'max:190', 'unique:users,email'],
            'role_id' => ['required', Rule::exists('roles', 'id')], 'password' => ['nullable', Password::min(10)->letters()->mixedCase()->numbers()]]);
        abort_if(Role::find($d['role_id'])->slug === 'super-admin' && ! $r->user()->isSuperAdmin(), 403);
        $generated = empty($d['password']);
        $password = $d['password'] ?? Str::password(16, symbols: false);
        $user = User::create(['name' => $d['name'], 'email' => $d['email'], 'role_id' => $d['role_id'], 'password' => $password,
            'must_change_password' => true, 'is_active' => true]);
        ActivityLogger::log('user.created', $user, "Created user {$user->email} ({$user->role->name})");

        return redirect()->route('admin.users.index')->with('success', "User {$user->email} created. They must change their password at first login."
            . ($generated ? " Temporary password (shown once): {$password}" : ''));
    }

    public function edit(User $user)
    {
        $this->guardTarget(request(), $user);

        return view('admin.users.form', ['user' => $user, 'roles' => $this->assignableRoles(), 'breadcrumbs' => ['Users & Roles' => route('admin.users.index'), $user->name => null]]);
    }

    public function update(Request $r, User $user)
    {
        $this->guardTarget($r, $user);
        $d = $r->validate(['name' => ['required', 'string', 'max:120'], 'email' => ['required', 'email', 'max:190', Rule::unique('users', 'email')->ignore($user->id)],
            'role_id' => ['required', Rule::exists('roles', 'id')], 'password' => ['nullable', Password::min(10)->letters()->mixedCase()->numbers()], 'is_active' => ['nullable', 'boolean']]);
        $newRole = Role::find($d['role_id']);
        abort_if($newRole->slug === 'super-admin' && ! $r->user()->isSuperAdmin(), 403);
        $active = $r->boolean('is_active');
        $self = $user->id === $r->user()->id;
        if ($this->lastSuperAdmin($user) && ($newRole->slug !== 'super-admin' || ! $active)) {
            throw ValidationException::withMessages(['role_id' => 'This is the last active Super Administrator. Create another one first.']);
        }
        if ($self && ! $active) {
            throw ValidationException::withMessages(['is_active' => 'You cannot deactivate your own account.']);
        }
        $roleChanged = $user->role_id !== (int) $d['role_id'];
        $oldRole = $user->role?->name;
        $user->fill(['name' => $d['name'], 'email' => $d['email'], 'role_id' => $d['role_id'], 'is_active' => $active]);
        if (! empty($d['password'])) {
            $user->password = $d['password'];
            $user->must_change_password = true;
        }
        $user->save();
        ActivityLogger::log($roleChanged ? 'user.role_changed' : 'user.updated', $user, $roleChanged ? "Changed role of {$user->email}: {$oldRole} → {$newRole->name}" : "Updated user {$user->email}");
        if (! empty($d['password'])) {
            ActivityLogger::log('user.password_reset', $user, "Set a new password for {$user->email}");
        }

        return redirect()->route('admin.users.index')->with('success', 'User saved.');
    }

    public function destroy(Request $r, User $user)
    {
        $this->guardTarget($r, $user);
        if ($user->id === $r->user()->id) {
            return back()->with('error', 'You cannot delete your own account.');
        }
        if ($this->lastSuperAdmin($user)) {
            return back()->with('error', 'This is the last active Super Administrator and cannot be deleted.');
        }
        $email = $user->email;
        $user->delete();
        ActivityLogger::log('user.deleted', null, "Deleted user {$email}");

        return redirect()->route('admin.users.index')->with('success', "{$email} deleted.");
    }
}
