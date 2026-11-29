@extends('layouts.admin')
@section('title', $project ? $project->title : 'New project')
@section('content')
@php $v = fn ($k, $d = '') => old($k, $project?->$k ?? $d); $cover = ($cid = $v('cover_media_id')) ? \App\Models\Media::find($cid) : null; @endphp
@if ($errors->any())<div class="alert alert-danger"><strong>Please fix:</strong><ul class="mb-0">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif
<form method="post" action="{{ $project ? route('admin.projects.update', $project) : route('admin.projects.store') }}" data-loading>@csrf @if ($project) @method('PUT') @endif
<datalist id="cats">@foreach ($categories as $c)<option value="{{ $c }}">@endforeach</datalist>
<div class="row g-3"><div class="col-lg-8">
    <div class="card mb-3"><div class="card-header bg-white fw-semibold">Project details</div><div class="card-body"><div class="row">
        <div class="col-md-8 mb-3"><label class="form-label small fw-semibold">Project name</label><input id="p-title" data-seo-title-source class="form-control" name="title" value="{{ $v('title') }}" required maxlength="160"></div>
        <div class="col-md-4 mb-3"><label class="form-label small fw-semibold">Web address</label><div class="input-group"><span class="input-group-text">/portfolio/</span><input id="p-slug" class="form-control" name="slug" value="{{ $v('slug') }}" required pattern="[a-z0-9]+(-[a-z0-9]+)*"></div></div>
        <div class="col-md-6 mb-3"><label class="form-label small fw-semibold">Client</label><input class="form-control" name="client" value="{{ $v('client') }}" maxlength="190"></div>
        <div class="col-md-6 mb-3"><label class="form-label small fw-semibold">Category <span class="text-muted fw-normal">(becomes a filter button)</span></label><input class="form-control" name="category" list="cats" value="{{ $v('category') }}" maxlength="120"></div>
        <div class="col-md-4 mb-3"><label class="form-label small fw-semibold">Completed on</label><input type="date" class="form-control" name="completed_on" value="{{ old('completed_on', $project?->completed_on?->format('Y-m-d')) }}"></div>
        <div class="col-md-4 mb-3"><label class="form-label small fw-semibold">Our role</label><input class="form-control" name="role" value="{{ $v('role') }}" maxlength="190"></div>
        <div class="col-md-4 mb-3"><label class="form-label small fw-semibold">Duration</label><input class="form-control" name="duration" value="{{ $v('duration') }}" maxlength="60" placeholder="6 weeks"></div>
        <div class="col-12 mb-3"><label class="form-label small fw-semibold">One-line summary <span class="text-muted fw-normal">(shown on the project card)</span></label><input class="form-control" name="summary" value="{{ $v('summary') }}" maxlength="255"></div>
        <div class="col-12 mb-3"><label class="form-label small fw-semibold">Tags <span class="text-muted fw-normal">(separate with commas; shown as small labels on the card)</span></label><input class="form-control" name="tags" value="{{ old('tags', implode(', ', $project?->tags ?? [])) }}" maxlength="500"></div>
        <div class="col-12 mb-3"><label class="form-label small fw-semibold">Live website address <span class="text-muted fw-normal">(optional - adds a “live demo” link)</span></label><input class="form-control" name="project_url" value="{{ $v('project_url') }}" placeholder="https://…" maxlength="500"></div>
    </div></div></div>
    <div class="card mb-3"><div class="card-header bg-white fw-semibold">Case study text</div><div class="card-body">
        <div class="mb-3"><label class="form-label small fw-semibold">Introduction</label><textarea class="form-control" name="intro" rows="3" maxlength="3000">{{ $v('intro') }}</textarea></div>
        <div class="mb-3"><label class="form-label small fw-semibold">Main text</label><textarea class="form-control" name="content" rows="10" maxlength="60000">{{ $v('content') }}</textarea>
            <div class="form-text">Leave a blank line between paragraphs. Basic formatting is allowed (&lt;strong&gt;, &lt;em&gt;, &lt;ul&gt;&lt;li&gt;, &lt;h3&gt;, &lt;a href&gt;); anything unsafe is removed automatically.</div></div>
        <div class="row"><div class="col-12 fw-semibold small mb-2">Client testimonial (optional)</div>
            <div class="col-12 mb-3"><textarea class="form-control" name="quote" rows="2" maxlength="1500" placeholder="What the client said…">{{ $v('quote') }}</textarea></div>
            <div class="col-md-6 mb-3"><input class="form-control" name="quote_author" value="{{ $v('quote_author') }}" placeholder="Name" maxlength="190"></div>
            <div class="col-md-6 mb-3"><input class="form-control" name="quote_role" value="{{ $v('quote_role') }}" placeholder="Position, company" maxlength="190"></div></div>
    </div></div>
    <div class="card mb-3"><div class="card-header bg-white d-flex justify-content-between align-items-center"><span class="fw-semibold">Gallery images <span class="text-muted fw-normal">(shown as a slider on the project page)</span></span><button type="button" class="btn btn-sm btn-outline-dark" id="g-add">+ Add image</button></div>
        <div class="card-body"><div id="g-list" class="d-flex flex-wrap gap-3">
        @foreach ($gallery as $m)<div class="g-item text-center" style="width:130px"><img src="{{ $m->url }}" alt="" style="width:130px;height:90px;object-fit:cover;border-radius:8px"><input type="hidden" name="gallery[]" value="{{ $m->id }}">
            <div class="btn-group btn-group-sm mt-1"><button type="button" class="btn btn-outline-secondary" data-g="up">←</button><button type="button" class="btn btn-outline-secondary" data-g="down">→</button><button type="button" class="btn btn-outline-danger" data-g="rm">✕</button></div></div>@endforeach</div>
            <div id="g-empty" class="text-muted small {{ $gallery->isEmpty() ? '' : 'd-none' }}">No gallery images. The cover image is used instead.</div></div></div>
    @include('admin.partials.seo-fields', ['seo' => $seo, 'previewUrl' => url('/portfolio/' . ($project->slug ?? 'your-project')), 'fallbackTitle' => ($project->title ?? 'Project name') . ' - ' . setting('site_name', config('app.name'))])
</div><div class="col-lg-4">
    <div class="card mb-3"><div class="card-header bg-white fw-semibold">Publish</div><div class="card-body">
        <select class="form-select mb-3" name="status"><option value="published" @selected($v('status', 'draft') === 'published')>Published - visible to everyone</option><option value="draft" @selected($v('status', 'draft') === 'draft')>Hidden - only admins can preview</option></select>
        <div class="form-check mb-3"><input type="checkbox" class="form-check-input" name="is_featured" value="1" id="feat" @checked(old('is_featured', $project?->is_featured))><label class="form-check-label small" for="feat">Featured project</label></div>
        <div class="mb-3"><label class="form-label small fw-semibold">Order in the list <span class="text-muted fw-normal">(small numbers first)</span></label><input type="number" min="0" class="form-control" name="position" value="{{ $v('position', 0) }}"></div>
        <button class="btn btn-brand w-100 mb-2" type="submit">Save project</button>
        @if ($project)<a class="btn btn-outline-secondary w-100" href="{{ url($project->path()) }}?preview=1" target="_blank" rel="noopener">{{ $project->status === 'published' ? 'View on website' : 'Preview' }}</a>@endif</div></div>
    <div class="card mb-3"><div class="card-header bg-white fw-semibold">Cover image</div><div class="card-body"><div class="cms-image-field" data-store-id>
        <img src="{{ $cover?->url }}" class="{{ $cover ? '' : 'd-none' }} mb-2 d-block w-100" alt=""><div class="cms-image-empty small text-muted mb-2 {{ $cover ? 'd-none' : '' }}">No cover image</div>
        <input type="hidden" name="cover_media_id" value="{{ $v('cover_media_id') }}" data-value><button type="button" class="btn btn-sm btn-outline-secondary" data-pick>Choose image</button> <button type="button" class="btn btn-sm btn-link text-danger" data-clear>Remove</button></div></div></div>
    @if ($project)<form method="post" action="{{ route('admin.projects.destroy', $project) }}" data-confirm="Delete the project “{{ $project->title }}” permanently?">@csrf @method('DELETE')<button class="btn btn-outline-danger w-100">Delete project</button></form>@endif
</div></div></form>
@push('scripts')<script>
(function(){var l=document.getElementById('g-list'),e=document.getElementById('g-empty');
function chk(){e.classList.toggle('d-none',l.children.length>0)}
document.getElementById('g-add').addEventListener('click',function(){CmsMedia.pick({kind:'image'},function(m){var d=document.createElement('div');d.className='g-item text-center';d.style.width='130px';
 d.innerHTML='<img src="'+m.url+'" alt="" style="width:130px;height:90px;object-fit:cover;border-radius:8px"><input type="hidden" name="gallery[]" value="'+m.id+'"><div class="btn-group btn-group-sm mt-1"><button type="button" class="btn btn-outline-secondary" data-g="up">←</button><button type="button" class="btn btn-outline-secondary" data-g="down">→</button><button type="button" class="btn btn-outline-danger" data-g="rm">✕</button></div>';l.appendChild(d);chk()})});
l.addEventListener('click',function(ev){var b=ev.target.closest('[data-g]');if(!b)return;var it=b.closest('.g-item'),a=b.dataset.g;
 if(a==='rm')it.remove();if(a==='up'&&it.previousElementSibling)l.insertBefore(it,it.previousElementSibling);if(a==='down'&&it.nextElementSibling)l.insertBefore(it.nextElementSibling,it);chk()});
var t=document.getElementById('p-title'),s=document.getElementById('p-slug'),touched=@json((bool) $project);s.addEventListener('input',function(){touched=true});
t.addEventListener('input',function(){if(!touched)s.value=t.value.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g,'').replace(/[^a-z0-9]+/g,'-').replace(/^-+|-+$/g,'')});})();
</script>@endpush
@endsection
