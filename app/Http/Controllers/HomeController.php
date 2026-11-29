<?php

namespace App\Http\Controllers;

use App\Models\Project;

class HomeController extends Controller
{
    public function index()
    {
        $locale = app()->getLocale();

        $projects = Project::query()
            ->where('status', 'published')
            ->where('is_featured', true)
            ->with('translations')
            ->orderBy('sort_order')
            ->latest()
            ->take(3)
            ->get();

        return view('home.index', compact('projects', 'locale'));
    }
}
