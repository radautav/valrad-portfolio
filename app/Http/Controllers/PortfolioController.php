<?php

namespace App\Http\Controllers;

use App\Models\Project;

class PortfolioController extends Controller
{
    public function index()
    {
        $locale = app()->getLocale();

        $projects = Project::query()
            ->where('status', 'published')
            ->with('translations')
            ->orderBy('sort_order')
            ->latest()
            ->get();

        return view('portfolio.index', compact('projects', 'locale'));
    }
}
