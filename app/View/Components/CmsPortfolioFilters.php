<?php

namespace App\View\Components;

use App\Models\Project;
use Illuminate\Support\Str;
use Illuminate\View\Component;
use Illuminate\View\View;

class CmsPortfolioFilters extends Component
{
    /** @var array<string,string> slug => label */
    public array $categories;

    public function __construct()
    {
        $this->categories = Project::published()->whereNotNull('category')->where('category', '!=', '')
            ->orderBy('position')->pluck('category')->unique()->mapWithKeys(fn ($c) => [Str::slug($c) ?: 'other' => $c])->all();
    }

    public function render(): View
    {
        return view('components.cms-portfolio-filters');
    }
}
