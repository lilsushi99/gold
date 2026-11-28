@extends('layouts.admin')
@section('title', 'Website Settings')
@section('content')
<ul class="nav nav-tabs mb-3">
    @foreach ($groups as $k => [$label])<li class="nav-item"><a class="nav-link {{ $k === $group ? 'active' : '' }}" href="{{ route('admin.settings.index', ['tab' => $k]) }}">{{ $label }}</a></li>@endforeach
</ul>
@if ($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif
<form class="card" style="max-width:820px" method="post" action="{{ route('admin.settings.update', $group) }}" data-loading>@csrf @method('PUT')
    <div class="card-body">
    @foreach ($groups[$group][1] as $key => [$label, $kind, $help])
        @php $val = old($key, $values[$key] ?? ''); @endphp
        <div class="mb-3">
            @if ($kind === 'bool')
                <div class="form-check"><input type="checkbox" class="form-check-input" name="{{ $key }}" value="1" id="s-{{ $key }}" @checked($val == '1')><label class="form-check-label fw-semibold small" for="s-{{ $key }}">{{ $label }}</label></div>
            @else
                <label class="form-label small fw-semibold" for="s-{{ $key }}">{{ $label }}</label>
                @if ($kind === 'media')
                    @php $m = $val ? ($media[$val] ?? null) : null; @endphp
                    <div class="cms-image-field" data-store-id>
                        <img src="{{ $m?->url }}" class="{{ $m ? '' : 'd-none' }} mb-2 d-block" alt="">
                        <div class="cms-image-empty small text-muted mb-2 {{ $m ? 'd-none' : '' }}">Not set</div>
                        <input type="hidden" id="s-{{ $key }}" name="{{ $key }}" value="{{ $val }}" data-value>
                        <button type="button" class="btn btn-sm btn-outline-secondary" data-pick>Choose image</button> <button type="button" class="btn btn-sm btn-link text-danger" data-clear>Remove</button></div>
                @elseif ($kind === 'textarea')<textarea id="s-{{ $key }}" name="{{ $key }}" class="form-control" rows="3" maxlength="2000">{{ $val }}</textarea>
                @elseif ($kind === 'code')<textarea id="s-{{ $key }}" name="{{ $key }}" class="form-control font-monospace small" rows="4" maxlength="10000" @disabled(! $isSuper)>{{ $val }}</textarea>
                @elseif (str_starts_with($kind, 'select:'))<select id="s-{{ $key }}" name="{{ $key }}" class="form-select">@foreach (explode('|', substr($kind, 7)) as $o)<option value="{{ $o }}" @selected($val === $o)>{{ ucfirst(str_replace('_', ' ', $o)) }}</option>@endforeach</select>
                @else<input id="s-{{ $key }}" type="{{ $kind === 'email' ? 'email' : 'text' }}" name="{{ $key }}" value="{{ $val }}" class="form-control" maxlength="2000">@endif
            @endif
            @if ($help)<div class="form-text">{{ $help }}</div>@endif
        </div>
    @endforeach
        <button class="btn btn-brand" type="submit">Save {{ strtolower($groups[$group][0]) }} settings</button>
    </div>
</form>
@endsection
