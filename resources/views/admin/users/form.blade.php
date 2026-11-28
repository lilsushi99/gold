@extends('layouts.admin')
@section('title', $user ? 'Edit user' : 'New user')
@section('content')
<form class="card" style="max-width:640px" method="post" action="{{ $user ? route('admin.users.update', $user) : route('admin.users.store') }}" data-loading>@csrf @if ($user) @method('PUT') @endif
<div class="card-body">
    @foreach ([['name', 'Full name', 'text'], ['email', 'Email address', 'email']] as [$f, $l, $t])
        <div class="mb-3"><label class="form-label fw-semibold">{{ $l }}</label><input type="{{ $t }}" name="{{ $f }}" class="form-control @error($f) is-invalid @enderror" value="{{ old($f, $user?->$f) }}" required maxlength="190">@error($f)<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
    @endforeach
    <div class="mb-3"><label class="form-label fw-semibold">Role</label><select name="role_id" class="form-select @error('role_id') is-invalid @enderror" required>
        @foreach ($roles as $r)<option value="{{ $r->id }}" @selected(old('role_id', $user?->role_id) == $r->id)>{{ $r->name }}{{ $r->description ? ' - ' . $r->description : '' }}</option>@endforeach</select>@error('role_id')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
    <div class="mb-3"><label class="form-label fw-semibold">{{ $user ? 'Set a new password (optional)' : 'Password (optional)' }}</label><input type="password" name="password" class="form-control @error('password') is-invalid @enderror" autocomplete="new-password">@error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
        <div class="form-text">{{ $user ? 'Leave empty to keep the current password. A new password must be changed at next login.' : 'Leave empty to generate a temporary password. The user must choose their own at first login.' }} At least 10 characters with upper and lower case letters and a number.</div></div>
    @if ($user)<div class="form-check mb-3"><input type="checkbox" name="is_active" value="1" id="act" class="form-check-input" @checked(old('is_active', $user->is_active))><label class="form-check-label" for="act">Account is active (can log in)</label>@error('is_active')<div class="text-danger small">{{ $message }}</div>@enderror</div>@endif
    <button class="btn btn-brand" type="submit">{{ $user ? 'Save user' : 'Create user' }}</button> <a class="btn btn-link" href="{{ route('admin.users.index') }}">Cancel</a>
</div></form>
@endsection
