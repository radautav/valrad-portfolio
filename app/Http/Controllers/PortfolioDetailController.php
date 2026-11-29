<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\View\View;

class PortfolioDetailController extends Controller
{
    public function show(string $locale, string $slug): View
    {
        $locale = app()->getLocale();

        $project = Project::query()
            ->where('status', 'published')
            ->whereHas('translations', function ($query) use ($slug, $locale) {
                $query->where('slug', $slug)
                    ->where('locale', $locale);
            })
            ->with('translations')
            ->firstOrFail();

        $translation = $project->translations
            ->firstWhere('locale', $locale);

        return view('portfolio.show', compact(
            'project',
            'translation',
            'locale'
        ));
    }
}