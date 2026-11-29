<?php

namespace App\Filament\Pages;

use App\Filament\Widgets\LatestProjects;
use App\Filament\Widgets\ProjectStats;
use App\Filament\Widgets\QuickActions;
use App\Filament\Widgets\WelcomeWidget;
use Filament\Pages\Dashboard as BaseDashboard;

class Dashboard extends BaseDashboard
{
    protected static ?string $title = 'VALRAD Dashboard';

    public function getWidgets(): array
    {
        return [
            WelcomeWidget::class,
            QuickActions::class,
            ProjectStats::class,
            LatestProjects::class,
        ];
    }

    public function getColumns(): int|array
    {
        return [
            'default' => 1,
            'md' => 2,
            'xl' => 4,
        ];
    }
}
