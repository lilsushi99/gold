@extends('layouts.admin')
@section('title', 'Portfolio')
@section('content')
<div class="d-flex flex-wrap gap-2 justify-content-between mb-3">
    <form method="get" class="d-flex gap-2 flex-wrap"><input class="form-control" style="width:230px" name="q" value="{{ request('q') }}" placeholder="Search projects…">
        <select class="form-select" style="width:170px" name="category" onchange="this.form.submit()"><option value="">All categories</option>@foreach ($categories as $c)<option @selected(request('category') === $c)>{{ $c }}</option>@endforeach</select>
        <select class="form-select" style="width:150px" name="status" onchange="this.form.submit()"><option value="">Any status</option><option value="published" @selected(request('status') === 'published')>Published</option><option value="draft" @selected(request('status') === 'draft')>Hidden</option></select>
        <button class="btn btn-outline-secondary">Search</button></form>
    <a class="btn btn-brand" href="{{ route('admin.projects.create') }}">+ New project</a></div>
<div class="card"><div class="table-responsive"><table class="table align-middle mb-0"><thead class="table-light"><tr><th></th><th>Project</th><th>Category</th><th>Status</th><th>Order</th><th></th></tr></thead><tbody>
@forelse ($projects as $p)
<tr><td style="width:70px">@if ($p->cover)<img src="{{ $p->cover->url }}" alt="" style="width:60px;height:44px;object-fit:cover;border-radius:6px">@endif</td>
<td><a class="fw-semibold text-decoration-none" href="{{ route('admin.projects.edit', $p) }}">{{ $p->title }}</a>@if ($p->is_featured)<span class="badge text-bg-warning ms-1">Featured</span>@endif<div class="small text-muted">{{ $p->client }}{{ $p->completed_on ? ' · ' . $p->completed_on->format('M Y') : '' }}</div></td>
<td>{{ $p->category }}</td><td><span class="badge text-bg-{{ $p->status === 'published' ? 'success' : 'secondary' }}">{{ $p->status === 'published' ? 'Published' : 'Hidden' }}</span></td><td>{{ $p->position }}</td>
<td class="text-end text-nowrap"><a class="btn btn-sm btn-outline-secondary" href="{{ url($p->path()) }}?preview=1" target="_blank" rel="noopener">{{ $p->status === 'published' ? 'View' : 'Preview' }}</a> <a class="btn btn-sm btn-brand" href="{{ route('admin.projects.edit', $p) }}">Edit</a></td></tr>
@empty<tr><td colspan="6" class="text-center text-muted py-4">No projects yet.</td></tr>@endforelse</tbody></table></div></div>
<div class="mt-3">{{ $projects->links('pagination::bootstrap-5') }}</div>
@endsection
