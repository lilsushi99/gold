@extends('layouts.admin')
@section('title', $role ? 'Edit role' : 'New role')
@section('content')
<form class="card" style="max-width:760px" method="post" action="{{ $role ? route('admin.roles.update', $role) : route('admin.roles.store') }}" data-loading>@csrf @if ($role) @method('PUT') @endif
<div class="card-body">
    <div class="mb-3"><label class="form-label fw-semibold">Role name</label><input name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $role?->name) }}" required maxlength="60">@error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
    <div class="mb-3"><label class="form-label fw-semibold">Description</label><input name="description" class="form-control" value="{{ old('description', $role?->description) }}" maxlength="255"></div>
    @foreach ($groups as $group => $perms)
        <div class="mb-3"><div class="fw-semibold small text-uppercase text-muted mb-1">{{ $group }}</div>
        @foreach ($perms as $p)<div class="form-check"><input class="form-check-input" type="checkbox" name="permissions[]" value="{{ $p->id }}" id="p{{ $p->id }}" @checked(in_array($p->id, old('permissions', $granted ?? [])))><label class="form-check-label" for="p{{ $p->id }}">{{ $p->label }}</label></div>@endforeach</div>
    @endforeach
    <button class="btn btn-brand" type="submit">Save role</button> <a class="btn btn-link" href="{{ route('admin.roles.index') }}">Cancel</a>
</div></form>
@endsection
