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

                Section::make(__('Project information'))
                    ->description(__('Basic project information'))
                    ->schema([
                        FileUpload::make('featured_image')
                            ->label(__('Featured image'))
                            ->image()
                            ->disk('public')
                            ->directory('projects')
                            ->columnSpanFull(),

                        TextInput::make('project_url')
                            ->label(__('Project URL'))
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
                            ->label(__('Project technologies'))
                            ->placeholder(__('Technologies placeholder'))
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                Section::make(__('Project categories'))
                    ->description(__('Select one or more categories'))
                    ->schema([
                        Select::make('categories')
                            ->label(__('Categories'))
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

                Section::make(__('Publication'))
                    ->schema([
                        Select::make('status')
                            ->label(__('Status'))
                            ->options([
                                'draft' => __('Draft status'),
                                'published' => __('Published status'),
                            ])
                            ->default('draft')
                            ->required(),

                        Toggle::make('is_featured')
                            ->label(__('Featured project'))
                            ->default(false),

                        TextInput::make('sort_order')
                            ->label(__('Sort order'))
                            ->numeric()
                            ->default(0)
                            ->required(),
                    ])
                    ->columns(3),

            ]);
    }
}
