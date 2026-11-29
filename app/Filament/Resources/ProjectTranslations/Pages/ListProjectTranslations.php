<?php

namespace App\Filament\Resources\ProjectTranslations\Pages;

use App\Filament\Resources\ProjectTranslations\ProjectTranslationResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListProjectTranslations extends ListRecords
{
    protected static string $resource = ProjectTranslationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
