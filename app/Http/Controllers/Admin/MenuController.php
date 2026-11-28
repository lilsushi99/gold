<?php

namespace App\Http\Controllers\Admin;

use App\Cms\SectionContent;
use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\MenuItem;
use App\Models\Page;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class MenuController extends Controller
{
    public const MAX_DEPTH = 3;          // top level + 2 nested levels (matches the template's mega-menu)

    public function index()
    {
        return redirect()->route('admin.menus.show', Menu::orderBy('id')->firstOrFail());
    }

    public function show(Menu $menu)
    {
        $items = $menu->items()->with('page')->orderBy('position')->get();

        return view('admin.menus.show', [
            'menu' => $menu, 'menus' => Menu::orderBy('id')->get(), 'tree' => $this->flatten($items),
            'pages' => Page::where('slug', '!=', '_global')->orderBy('title')->get(['id', 'title', 'slug', 'is_home']),
            'breadcrumbs' => ['Navigation' => null],
        ]);
    }

    /** Depth-first list: [['item' => MenuItem, 'depth' => 0..2, 'siblings' => n, 'index' => i], ...] */
    private function flatten($items, $parent = null, int $depth = 0): array
    {
        $kids = $items->where('parent_id', $parent)->values();
        $out = [];
        foreach ($kids as $i => $item) {
            $out[] = ['item' => $item, 'depth' => $depth, 'siblings' => $kids->count(), 'index' => $i];
            $out = array_merge($out, $this->flatten($items, $item->id, $depth + 1));
        }

        return $out;
    }

    private function depthOf(?int $parentId): int
    {
        $d = -1;                                  // depth of the node itself (top level = 0)
        while ($parentId) {
            $d++;
            $parentId = MenuItem::whereKey($parentId)->value('parent_id');
        }

        return $d;
    }

    private function descendantIds(MenuItem $item): array
    {
        $ids = [];
        foreach ($item->children as $c) {
            $ids[] = $c->id;
            $ids = array_merge($ids, $this->descendantIds($c));
        }

        return $ids;
    }

    private function validated(Request $r, Menu $menu, ?MenuItem $editing = null): array
    {
        $d = $r->validate([
            'label' => ['required', 'string', 'max:120'], 'type' => ['required', 'in:page,url'],
            'page_id' => ['nullable', 'integer', 'exists:pages,id'], 'url' => ['nullable', 'string', 'max:500'],
            'target' => ['required', 'in:_self,_blank'], 'parent_id' => ['nullable', 'integer'], 'is_active' => ['nullable', 'boolean'],
            'css_class' => ['nullable', 'string', 'max:120', 'regex:/^[A-Za-z0-9_\- ]*$/'],
        ]);
        if ($d['type'] === 'page') {
            if (empty($d['page_id']) || Page::whereKey($d['page_id'])->where('slug', '_global')->exists()) {
                throw ValidationException::withMessages(['page_id' => 'Choose the page this item links to.']);
            }
            $d['url'] = null;
        } else {
            $url = trim((string) ($d['url'] ?? ''));
            if ($url === '' || ($e = SectionContent::urlError($url))) {
                throw ValidationException::withMessages(['url' => $e ?? 'Enter the web address this item links to (https://… or /page).']);
            }
            $d['url'] = $url;
            $d['page_id'] = null;
        }
        if (! empty($d['parent_id'])) {
            $parent = MenuItem::where('menu_id', $menu->id)->find($d['parent_id']);
            if (! $parent || ($editing && ($parent->id === $editing->id || in_array($parent->id, $this->descendantIds($editing), true)))) {
                throw ValidationException::withMessages(['parent_id' => 'That is not a valid parent for this item.']);
            }
            $subtree = $editing ? $this->subtreeHeight($editing) : 0;
            if ($this->depthOf($parent->id) + 1 + $subtree >= self::MAX_DEPTH) {
                throw ValidationException::withMessages(['parent_id' => 'Menus can have at most ' . self::MAX_DEPTH . ' levels.']);
            }
        } else {
            $d['parent_id'] = null;
        }
        $d['is_active'] = $r->boolean('is_active');

        return $d;
    }

    private function subtreeHeight(MenuItem $item): int
    {
        return $item->children->isEmpty() ? 0 : 1 + $item->children->map(fn ($c) => $this->subtreeHeight($c))->max();
    }

    public function store(Request $r, Menu $menu)
    {
        $d = $this->validated($r, $menu);
        $d['menu_id'] = $menu->id;
        $d['position'] = ($menu->items()->where('parent_id', $d['parent_id'])->max('position') ?? -1) + 1;
        $item = MenuItem::create($d);
        ActivityLogger::log('menu.item_added', $item, "Added “{$item->label}” to the {$menu->name}");

        return back()->with('success', "“{$item->label}” added to the menu.");
    }

    public function update(Request $r, Menu $menu, MenuItem $item)
    {
        abort_unless($item->menu_id === $menu->id, 404);
        $d = $this->validated($r, $menu, $item);
        if (($d['parent_id'] ?? null) !== $item->parent_id) {
            $d['position'] = ($menu->items()->where('parent_id', $d['parent_id'])->max('position') ?? -1) + 1;
        }
        $item->update($d);
        ActivityLogger::log('menu.item_updated', $item, "Updated menu item “{$item->label}”");

        return back()->with('success', 'Menu item saved.');
    }

    public function move(Request $r, Menu $menu, MenuItem $item)
    {
        abort_unless($item->menu_id === $menu->id, 404);
        $dir = $r->validate(['dir' => ['required', 'in:up,down']])['dir'];
        $sibs = $menu->items()->where('parent_id', $item->parent_id)->orderBy('position')->orderBy('id')->get()->values();
        $i = $sibs->search(fn ($s) => $s->id === $item->id);
        $j = $dir === 'up' ? $i - 1 : $i + 1;
        if (isset($sibs[$j])) {
            $order = $sibs->pluck('id')->all();
            [$order[$i], $order[$j]] = [$order[$j], $order[$i]];
            foreach ($order as $pos => $id) {
                MenuItem::whereKey($id)->update(['position' => $pos]);
            }
        }

        return back();
    }

    public function toggle(Menu $menu, MenuItem $item)
    {
        abort_unless($item->menu_id === $menu->id, 404);
        $item->update(['is_active' => ! $item->is_active]);

        return back()->with('success', $item->is_active ? 'Item is now shown.' : 'Item is now hidden from the menu.');
    }

    public function destroy(Menu $menu, MenuItem $item)
    {
        abort_unless($item->menu_id === $menu->id, 404);
        $n = count($this->descendantIds($item));
        $label = $item->label;
        $item->delete();
        ActivityLogger::log('menu.item_removed', null, "Removed menu item “{$label}”");

        return back()->with('success', "“{$label}” removed" . ($n ? " together with its {$n} sub-item(s)." : '.'));
    }
}
