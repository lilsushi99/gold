<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Models\Project;
use App\Services\SeoService;
use App\Cms\SectionRenderer;

class ProjectController extends Controller
{
    public function show(string $slug)
    {
        $project = Project::with(['cover', 'seo'])->where('slug', $slug)->firstOrFail();
        $preview = request()->boolean('preview') && auth()->user()?->hasPermission('content.manage');
        abort_unless($project->status === 'published' || $preview, 404);

        $gallery = $project->galleryMedia();
        if ($gallery->isEmpty() && $project->cover) {
            $gallery = collect([$project->cover]);
        }
        $related = Project::published()->with('cover')->where('id', '!=', $project->id)
            ->orderByRaw('category = ? desc', [$project->category])->orderBy('position')->limit(3)->get();

        $globalPage = Page::where('slug', '_global')->first();
        $globals = ($globalPage?->sections ?? collect())->keyBy('type')->map(fn ($s) => SectionRenderer::render($s));

        return response()->view('layouts.app', [
            'variant' => 'inner', 'page' => null,
            'seo' => SeoService::forProject($project),
            'body' => view('portfolio.show', compact('project', 'gallery', 'related'))->render(),
            'globals' => $globals, 'preview' => $preview && $project->status !== 'published',
            'previewLabel' => $project->status, 'mainClass' => 'bg-neutral-50',
        ])->header('X-Robots-Tag', $preview ? 'noindex' : null);
    }
}
