<?php

namespace App\Http\Controllers;

use App\Cms\SectionRenderer;
use App\Models\Page;
use App\Services\SeoService;

class PageController extends Controller
{
    public function home()
    {
        return $this->render(Page::where('is_home', true)->firstOrFail());
    }

    public function show(string $slug)
    {
        // The homepage has one canonical URL: "/".
        if ($slug === 'home') {
            return redirect('/', 301);
        }

        return $this->render(Page::where('slug', $slug)->where('slug', '!=', '_global')->firstOrFail(), $slug === '404' ? 404 : 200);
    }

    /** Branded 404 page (editable in the admin like any other page). */
    public function notFound()
    {
        $page = Page::where('slug', '404')->first();

        return $page ? $this->render($page, 404, true) : null;
    }

    private function render(Page $page, int $status = 200, bool $force = false)
    {
        $user = auth()->user();
        $preview = request()->boolean('preview') && $user?->hasPermission('pages.manage');

        // Drafts / unpublished / future-scheduled pages are invisible to the public (404, not 403).
        abort_unless($force || $page->isPublic() || $preview, 404);

        $page->loadMissing('seo');
        $globalPage = Page::where('slug', '_global')->first();

        if ($preview && $page->hasDraft()) {
            // Admin preview shows the UNPUBLISHED draft; visitors keep seeing the live version.
            $d = $page->draft;
            $page->title = $d['title'] ?? $page->title;
            $body = collect($d['sections'])->map(fn ($s) => SectionRenderer::renderData($s['type'], $s['content'] ?? null, $s['is_visible'] ?? true))->implode("\n");
        } else {
            $sections = $page->sections()->where('is_visible', true)->orderBy('position')->get();
            $body = $sections->map(fn ($s) => SectionRenderer::render($s))->implode("\n");
        }

        if ($preview && $globalPage?->hasDraft()) {
            $globals = collect($globalPage->draft['sections'])->mapWithKeys(fn ($s) => [$s['type'] => SectionRenderer::renderData($s['type'], $s['content'] ?? null, $s['is_visible'] ?? true)]);
        } else {
            $globals = ($globalPage?->sections ?? collect())->keyBy('type')->map(fn ($s) => SectionRenderer::render($s));
        }

        return response()->view('layouts.app', [
            'variant' => $page->template === 'inner' ? 'inner' : 'home',
            'page' => $page,
            'seo' => SeoService::forPage($page),
            'body' => $body,
            'globals' => $globals,
            'preview' => $preview,
        ], $status)->header('X-Robots-Tag', $preview ? 'noindex' : null);
    }
}
