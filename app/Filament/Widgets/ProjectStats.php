<?php

namespace App\Filament\Widgets;

use App\Models\Project;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class ProjectStats extends StatsOverviewWidget
{
    protected int|string|array $columnSpan = [
        'default' => 1,
        'md' => 2,
        'xl' => 4,
    ];
    protected ?string $pollingInterval = '30s';

    protected function getColumns(): int|array
    {
        return [
            'default' => 1,
            'sm' => 2,
            'xl' => 4,
        ];
    }

    protected function getStats(): array
    {
        $total = Project::count();

        $published = Project::where('status', 'published')->count();

        $drafts = Project::where('status', 'draft')->count();

        $featured = Project::where('is_featured', true)->count();

        $publishedPercentage = $total > 0
            ? round(($published / $total) * 100)
            : 0;

        $draftsPercentage = $total > 0
            ? round(($drafts / $total) * 100)
            : 0;

        return [
            Stat::make('Всего проектов', $total)
                ->description('Все проекты в портфолио')
                ->descriptionIcon('heroicon-o-rectangle-stack')
                ->color('primary'),

            Stat::make('Опубликовано', $published)
                ->description($publishedPercentage . '% от всех проектов')
                ->descriptionIcon('heroicon-o-check-circle')
                ->color('success'),

            Stat::make('Черновики', $drafts)
                ->description($draftsPercentage . '% от всех проектов')
                ->descriptionIcon('heroicon-o-document-text')
                ->color('warning'),

            Stat::make('Избранные проекты', $featured)
                ->description('Отмечены как избранные')
                ->descriptionIcon('heroicon-o-star')
                ->color('info'),
        ];
    }
}
