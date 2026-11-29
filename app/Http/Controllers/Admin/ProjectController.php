<?php

namespace App\Http\Controllers\Admin;

use App\Cms\SectionContent;
use App\Http\Controllers\Controller;
use App\Models\Media;
use App\Models\Project;
use App\Services\ActivityLogger;
use App\Services\SeoForm;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProjectController extends Controller
{
    public function index(Request $r)
    {
        $projects = Project::with('cover')->when($r->filled('q'), function ($q) use ($r) {
            $t = '%' . addcslashes($r->string('q'), '%_\\') . '%';
            $q->where(fn ($q) => $q->where('title', 'like', $t)->orWhere('client', 'like', $t)->orWhere('category', 'like', $t));
        })->when(in_array($r->string('status')->toString(), ['draft', 'published'], true), fn ($q) => $q->where('status', $r->string('status')))
            ->when($r->filled('category'), fn ($q) => $q->where('category', $r->string('category')))
            ->orderBy('position')->orderByDesc('id')->paginate(15)->withQueryString();

        return view('admin.projects.index', ['projects' => $projects, 'categories' => Project::whereNotNull('category')->distinct()->pluck('category'), 'breadcrumbs' => ['Portfolio' => null]]);
    }

    public function create()
    {
        return view('admin.projects.form', $this->formData(null, ['Portfolio' => route('admin.projects.index'), 'New project' => null]));
    }

    private function formData(?Project $p, array $crumbs): array
    {
        return ['project' => $p, 'categories' => Project::whereNotNull('category')->distinct()->pluck('category'), 'breadcrumbs' => $crumbs,
            'gallery' => $p ? $p->galleryMedia() : collect(), 'seo' => $p?->seo];
    }

    private function rules(?Project $p): array
    {
        return [
            'title' => ['required', 'string', 'max:160'], 'slug' => ['required', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', 'max:160', Rule::unique('projects', 'slug')->ignore($p?->id)],
            'client' => ['nullable', 'string', 'max:190'], 'category' => ['nullable', 'string', 'max:120'], 'completed_on' => ['nullable', 'date'],
            'role' => ['nullable', 'string', 'max:190'], 'duration' => ['nullable', 'string', 'max:60'], 'summary' => ['nullable', 'string', 'max:255'],
            'intro' => ['nullable', 'string', 'max:3000'], 'content' => ['nullable', 'string', 'max:60000'], 'tags' => ['nullable', 'string', 'max:500'],
            'quote' => ['nullable', 'string', 'max:1500'], 'quote_author' => ['nullable', 'string', 'max:190'], 'quote_role' => ['nullable', 'string', 'max:190'],
            'cover_media_id' => ['nullable', 'integer', 'exists:media,id'], 'gallery' => ['nullable', 'array', 'max:30'], 'gallery.*' => ['integer', 'exists:media,id'],
            'project_url' => ['nullable', 'string', 'max:500'], 'position' => ['nullable', 'integer', 'min:0', 'max:9999'], 'status' => ['required', 'in:draft,published'],
        ];
    }

    private function payload(Request $r, ?Project $p): array
    {
        $d = $r->validate($this->rules($p));
        if (! empty($d['project_url']) && ($e = SectionContent::urlError($d['project_url']) ?? (preg_match('#^https?://#i', $d['project_url']) ? null : 'Enter a full web address starting with https://'))) {
            throw \Illuminate\Validation\ValidationException::withMessages(['project_url' => $e]);
        }
        $d['tags'] = collect(explode(',', (string) ($d['tags'] ?? '')))->map(fn ($t) => Str::limit(trim(strip_tags($t)), 40, ''))->filter()->unique()->take(12)->values()->all();
        $d['gallery'] = array_values(array_map('intval', $d['gallery'] ?? []));
        $d['content'] = \App\Support\Html::clean($d['content'] ?? '');
        $d['is_featured'] = $r->boolean('is_featured');
        $d['position'] = $d['position'] ?? 0;

        return $d;
    }

    public function store(Request $r)
    {
        $data = $this->payload($r, null);
        $p = \Illuminate\Support\Facades\DB::transaction(function () use ($data, $r) {
            $p = Project::create($data);
            SeoForm::save($p, $r);        // validation failure rolls back the project too

            return $p;
        });
        ActivityLogger::log('project.created', $p, "Created project “{$p->title}”");

        return redirect()->route('admin.projects.edit', $p)->with('success', 'Project created.');
    }

    public function edit(Project $project)
    {
        return view('admin.projects.form', $this->formData($project, ['Portfolio' => route('admin.projects.index'), $project->title => null]));
    }

    public function update(Request $r, Project $project)
    {
        $data = $this->payload($r, $project);
        \Illuminate\Support\Facades\DB::transaction(function () use ($project, $data, $r) {
            $project->update($data);
            SeoForm::save($project, $r);  // validation failure rolls back the project update too
        });
        ActivityLogger::log('project.updated', $project, "Updated project “{$project->title}”");

        return back()->with('success', $project->status === 'published' ? 'Project saved and live.' : 'Project saved (still hidden from visitors).');
    }

    public function destroy(Project $project)
    {
        $t = $project->title;
        $project->seo()?->delete();
        $project->delete();
        ActivityLogger::log('project.deleted', null, "Deleted project “{$t}”");

        return redirect()->route('admin.projects.index')->with('success', "“{$t}” deleted.");
    }
}
