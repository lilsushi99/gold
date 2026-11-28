@extends('layouts.admin')
@section('title', 'Navigation')
@section('content')
<p class="text-muted">This is the main menu shown in the website header. Items with sub-items become dropdown menus (up to three levels).</p>
@if ($errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif
<div class="row g-3">
    <div class="col-lg-7">
        <div class="card"><div class="card-header bg-white fw-semibold">{{ $menu->name }}</div>
        <div class="list-group list-group-flush">
        @forelse ($tree as $row)
            @php $it = $row['item']; @endphp
            <div class="list-group-item {{ $it->is_active ? '' : 'bg-light' }}" style="padding-left:{{ 1 + $row['depth'] * 1.6 }}rem">
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <div class="me-auto"><span class="fw-semibold {{ $it->is_active ? '' : 'text-muted' }}">{{ $row['depth'] ? '↳ ' : '' }}{{ $it->label }}</span>
                        @unless ($it->is_active)<span class="badge text-bg-secondary">Hidden</span>@endunless
                        <div class="small text-muted">{{ $it->type === 'page' ? 'Page: ' . ($it->page?->title ?? '(page removed)') : $it->url }}{{ $it->target === '_blank' ? ' · new tab' : '' }}</div></div>
                    <div class="btn-group btn-group-sm">
                        <form method="post" action="{{ route('admin.menus.items.move', [$menu, $it]) }}">@csrf<input type="hidden" name="dir" value="up"><button class="btn btn-outline-secondary" @disabled($row['index'] === 0) title="Move up">↑</button></form>
                        <form method="post" action="{{ route('admin.menus.items.move', [$menu, $it]) }}">@csrf<input type="hidden" name="dir" value="down"><button class="btn btn-outline-secondary" @disabled($row['index'] === $row['siblings'] - 1) title="Move down">↓</button></form></div>
                    <form method="post" action="{{ route('admin.menus.items.toggle', [$menu, $it]) }}">@csrf<button class="btn btn-sm btn-outline-secondary">{{ $it->is_active ? 'Hide' : 'Show' }}</button></form>
                    <button class="btn btn-sm btn-brand" type="button" data-bs-toggle="collapse" data-bs-target="#edit-{{ $it->id }}">Edit</button>
                    <form method="post" action="{{ route('admin.menus.items.destroy', [$menu, $it]) }}" data-confirm="Remove “{{ $it->label }}” from the menu{{ $it->children->isNotEmpty() ? ' and all of its sub-items' : '' }}?">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Remove</button></form>
                </div>
                <div class="collapse mt-3" id="edit-{{ $it->id }}"><form method="post" action="{{ route('admin.menus.items.update', [$menu, $it]) }}" data-loading>@csrf @method('PUT')
                    @include('admin.menus._form', ['item' => $it, 'prefix' => 'e' . $it->id])
                    <button class="btn btn-sm btn-brand mt-3" type="submit">Save item</button></form></div>
            </div>
        @empty
            <div class="list-group-item text-muted">The menu is empty. Add your first item on the right.</div>
        @endforelse
        </div></div>
    </div>
    <div class="col-lg-5">
        <form class="card" method="post" action="{{ route('admin.menus.items.store', $menu) }}" data-loading>@csrf
            <div class="card-header bg-white fw-semibold">Add a menu item</div>
            <div class="card-body">@include('admin.menus._form', ['item' => null, 'prefix' => 'new'])
                <button class="btn btn-brand mt-3" type="submit">Add to menu</button></div>
        </form>
    </div>
</div>
@endsection
