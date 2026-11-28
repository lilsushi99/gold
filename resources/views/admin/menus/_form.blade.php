{{-- vars: $menu, $pages, $tree, $item (MenuItem|null), $prefix --}}
@php $it = $item ?? null; $type = old('type', $it->type ?? 'page'); @endphp
<div class="row g-2">
    <div class="col-md-6"><label class="form-label small fw-semibold">Menu label</label><input class="form-control form-control-sm" name="label" value="{{ old('label', $it->label ?? '') }}" required maxlength="120"></div>
    <div class="col-md-6"><label class="form-label small fw-semibold">Links to</label>
        <select class="form-select form-select-sm" name="type" onchange="this.closest('form').querySelectorAll('[data-for]').forEach(e=>e.classList.toggle('d-none',e.dataset.for!==this.value))">
            <option value="page" @selected($type === 'page')>A page of this website</option><option value="url" @selected($type === 'url')>Any web address</option></select></div>
    <div class="col-md-6 {{ $type === 'page' ? '' : 'd-none' }}" data-for="page"><label class="form-label small fw-semibold">Page</label>
        <select class="form-select form-select-sm" name="page_id"><option value="">Choose…</option>@foreach ($pages as $p)<option value="{{ $p->id }}" @selected(old('page_id', $it->page_id ?? null) == $p->id)>{{ $p->title }}{{ $p->is_home ? ' (Home)' : '' }}</option>@endforeach</select></div>
    <div class="col-md-6 {{ $type === 'url' ? '' : 'd-none' }}" data-for="url"><label class="form-label small fw-semibold">Web address</label><input class="form-control form-control-sm" name="url" value="{{ old('url', $it->url ?? '') }}" placeholder="https://… or /page" maxlength="500"></div>
    <div class="col-md-6"><label class="form-label small fw-semibold">Place it under</label>
        <select class="form-select form-select-sm" name="parent_id"><option value="">Top level of the menu</option>
            @foreach ($tree as $row)@if ($row['depth'] < 2 && (! $it || $row['item']->id !== $it->id))<option value="{{ $row['item']->id }}" @selected(old('parent_id', $it->parent_id ?? null) == $row['item']->id)>{{ str_repeat('— ', $row['depth']) }}{{ $row['item']->label }}</option>@endif @endforeach</select></div>
    <div class="col-md-3"><label class="form-label small fw-semibold">Opens in</label><select class="form-select form-select-sm" name="target"><option value="_self" @selected(old('target', $it->target ?? '_self') === '_self')>Same tab</option><option value="_blank" @selected(old('target', $it->target ?? '') === '_blank')>New tab</option></select></div>
    <div class="col-md-3 d-flex align-items-end"><div class="form-check"><input class="form-check-input" type="checkbox" name="is_active" value="1" id="act-{{ $prefix }}" @checked(old('is_active', $it->is_active ?? true))><label class="form-check-label small" for="act-{{ $prefix }}">Show in menu</label></div></div>
</div>
