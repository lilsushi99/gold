@extends('layouts.admin')
@section('title', 'Users & Roles')
@section('content')
<div class="d-flex flex-wrap gap-2 justify-content-between mb-3">
    <form method="get" class="d-flex gap-2"><input class="form-control" style="width:240px" name="q" value="{{ request('q') }}" placeholder="Search users…">
        <select class="form-select" style="width:200px" name="role" onchange="this.form.submit()"><option value="">All roles</option>@foreach ($roles as $r)<option value="{{ $r->id }}" @selected(request('role') == $r->id)>{{ $r->name }}</option>@endforeach</select>
        <button class="btn btn-outline-secondary">Search</button></form>
    <div class="d-flex gap-2">@if (auth()->user()->isSuperAdmin())<a class="btn btn-outline-dark" href="{{ route('admin.roles.index') }}">Manage roles</a>@endif<a class="btn btn-brand" href="{{ route('admin.users.create') }}">+ New user</a></div>
</div>
<div class="card"><div class="table-responsive"><table class="table align-middle mb-0"><thead class="table-light"><tr><th>Name</th><th>Role</th><th>Status</th><th>Last login</th><th></th></tr></thead><tbody>
@foreach ($users as $u)
<tr><td><div class="fw-semibold">{{ $u->name }} @if ($u->id === auth()->id())<span class="badge text-bg-light">You</span>@endif</div><div class="small text-muted">{{ $u->email }}</div></td>
<td>{{ $u->role?->name ?? '-' }}</td><td><span class="badge text-bg-{{ $u->is_active ? 'success' : 'secondary' }}">{{ $u->is_active ? 'Active' : 'Deactivated' }}</span></td>
<td class="small text-muted">{{ $u->last_login_at?->diffForHumans() ?? 'Never' }}</td>
<td class="text-end text-nowrap">@if (! ($u->isSuperAdmin() && ! auth()->user()->isSuperAdmin()))<a class="btn btn-sm btn-brand" href="{{ route('admin.users.edit', $u) }}">Edit</a>
@if ($u->id !== auth()->id())<form class="d-inline" method="post" action="{{ route('admin.users.destroy', $u) }}" data-confirm="Delete {{ $u->name }}? They will no longer be able to log in.">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form>@endif @endif</td></tr>
@endforeach</tbody></table></div></div>
<div class="mt-3">{{ $users->links('pagination::bootstrap-5') }}</div>
@endsection
