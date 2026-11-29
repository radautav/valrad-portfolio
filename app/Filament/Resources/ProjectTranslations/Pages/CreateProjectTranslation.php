<?php

namespace App\Filament\Resources\ProjectTranslations\Pages;

use App\Filament\Resources\ProjectTranslations\ProjectTranslationResource;
use Filament\Resources\Pages\CreateRecord;

class CreateProjectTranslation extends CreateRecord
{
    protected static string $resource = ProjectTranslationResource::class;

    protected function getRedirectUrl(): string
    {
        return url('/admin/projects');
    }
}
