<?php

namespace App\Filament\Resources\ProjectTranslations\Pages;

use App\Filament\Resources\ProjectTranslations\ProjectTranslationResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditProjectTranslation extends EditRecord
{
    protected static string $resource = ProjectTranslationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return url('/admin/projects');
    }
}
