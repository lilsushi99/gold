<?php

namespace App\View\Components;

use App\Models\Project;
use Illuminate\View\Component;
use Illuminate\View\View;

class CmsPortfolioGrid extends Component
{
    public $projects;

    public function __construct()
    {
        $this->projects = Project::published()->with('cover')->orderBy('position')->orderByDesc('completed_on')->orderByDesc('id')->get();
    }

    public function render(): View
    {
        return view('components.cms-portfolio-grid');
    }
}
