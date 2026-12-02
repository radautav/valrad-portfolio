<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;

class WelcomeWidget extends Widget
{
    protected int|string|array $columnSpan = [
        'default' => 1,
        'md' => 1,
        'xl' => 2,
    ];

    protected string $view = 'filament.widgets.welcome-widget';
}