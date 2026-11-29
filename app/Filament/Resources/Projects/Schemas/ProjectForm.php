<?php

namespace App\Filament\Resources\Projects\Schemas;

use App\Models\ProjectCategory;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\TagsInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ProjectForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                Section::make('Project Information')
                    ->description('Основная информация о проекте')
                    ->schema([
                        FileUpload::make('featured_image')
                            ->label('Главное изображение')
                            ->image()
                            ->disk('public')
                            ->directory('projects')
                            ->columnSpanFull(),

                        TextInput::make('project_url')
                            ->label('Ссылка на проект')
                            ->url()
                            ->maxLength(255),

                        TextInput::make('github_url')
                            ->label('GitHub')
                            ->url()
                            ->maxLength(255),

                        TextInput::make('figma_url')
                            ->label('Figma')
                            ->url()
                            ->maxLength(255),

                        TagsInput::make('technologies')
                            ->label('Технологии проекта')
                            ->placeholder('Например: PHP, Laravel, MySQL')
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                Section::make('Категории проекта')
                    ->description('Выбери одну или несколько категорий')
                    ->schema([
                        Select::make('categories')
                            ->label('Категории')
                            ->relationship(
                                name: 'categories',
                                titleAttribute: 'slug'
                            )
                            ->getOptionLabelFromRecordUsing(
                                fn (ProjectCategory $record): string =>
                                    $record->translations
                                        ->firstWhere('locale', app()->getLocale())?->name
                                    ?? $record->translations
                                        ->firstWhere('locale', 'ru')?->name
                                    ?? $record->slug
                            )
                            ->multiple()
                            ->searchable()
                            ->preload()
                            ->columnSpanFull(),
                    ]),

                Section::make('Publication')
                    ->schema([
                        Select::make('status')
                            ->label('Статус')
                            ->options([
                                'draft' => 'Черновик',
                                'published' => 'Опубликован',
                            ])
                            ->default('draft')
                            ->required(),

                        Toggle::make('is_featured')
                            ->label('Избранный проект')
                            ->default(false),

                        TextInput::make('sort_order')
                            ->label('Порядок отображения')
                            ->numeric()
                            ->default(0)
                            ->required(),
                    ])
                    ->columns(3),

            ]);
    }
}
