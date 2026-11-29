<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function index(): Response
    {
        $locales = ['ru', 'ro', 'en'];

        $urls = [];

        // Главная, портфолио и страница «Обо мне»
        foreach ($locales as $locale) {
            $urls[] = [
                'loc' => url("/{$locale}"),
                'lastmod' => null,
            ];

            $urls[] = [
                'loc' => url("/{$locale}/portfolio"),
                'lastmod' => null,
            ];

            $urls[] = [
                'loc' => url("/{$locale}/about"),
                'lastmod' => null,
            ];
        }

        // Опубликованные проекты и их переводы
        $projects = Project::query()
            ->where('status', 'published')
            ->with('translations')
            ->get();

        foreach ($projects as $project) {
            foreach ($project->translations as $translation) {
                if (!in_array($translation->locale, $locales, true)) {
                    continue;
                }

                $urls[] = [
                    'loc' => url(
                        "/{$translation->locale}/portfolio/{$translation->slug}"
                    ),
                    'lastmod' => $translation->updated_at?->toDateString(),
                ];
            }
        }

        return response()
            ->view('sitemap', compact('urls'))
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
