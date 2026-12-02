<?php

namespace App\Filament\Resources\ProjectTranslations;

use App\Filament\Resources\ProjectTranslations\Pages\CreateProjectTranslation;
use App\Filament\Resources\ProjectTranslations\Pages\EditProjectTranslation;
use App\Filament\Resources\ProjectTranslations\Pages\ListProjectTranslations;
use App\Filament\Resources\ProjectTranslations\Schemas\ProjectTranslationForm;
use App\Filament\Resources\ProjectTranslations\Tables\ProjectTranslationsTable;
use App\Models\ProjectTranslation;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ProjectTranslationResource extends Resource
{
    protected static ?string $model = ProjectTranslation::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'title';

    protected static bool $shouldRegisterNavigation = false;

    public static function getModelLabel(): string
    {
        return __('Project translation');
    }

    public static function getPluralModelLabel(): string
    {
        return __('Project translations');
    }

    public static function form(Schema $schema): Schema
    {
        return ProjectTranslationForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ProjectTranslationsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListProjectTranslations::route('/'),
            'create' => CreateProjectTranslation::route('/create'),
            'edit' => EditProjectTranslation::route('/{record}/edit'),
        ];
    }
}
