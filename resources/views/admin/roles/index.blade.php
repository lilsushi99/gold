@extends('layouts.admin')
@section('title', 'Roles')
@section('content')
<div class="d-flex justify-content-between mb-3"><p class="text-muted mb-0">A role is a set of permissions. Assign roles to users to control what they can do.</p><a class="btn btn-brand" href="{{ route('admin.roles.create') }}">+ New role</a></div>
<div class="card"><table class="table align-middle mb-0"><thead class="table-light"><tr><th>Role</th><th>Permissions</th><th>Users</th><th></th></tr></thead><tbody>
@foreach ($roles as $r)<tr><td><div class="fw-semibold">{{ $r->name }} @if ($r->is_system)<span class="badge text-bg-light">Built-in</span>@endif</div><div class="small text-muted">{{ $r->description }}</div></td>
<td>{{ $r->slug === 'super-admin' ? 'Everything' : $r->permissions_count }}</td><td>{{ $r->users_count }}</td>
<td class="text-end text-nowrap">@if ($r->slug !== 'super-admin')<a class="btn btn-sm btn-brand" href="{{ route('admin.roles.edit', $r) }}">Edit permissions</a>@endif
@unless ($r->is_system)<form class="d-inline" method="post" action="{{ route('admin.roles.destroy', $r) }}" data-confirm="Delete the role “{{ $r->name }}”?">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger" @disabled($r->users_count)>Delete</button></form>@endunless</td></tr>@endforeach</tbody></table></div>
@endsection
