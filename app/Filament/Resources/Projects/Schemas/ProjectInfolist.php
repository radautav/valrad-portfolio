<?php

namespace App\Filament\Resources\Projects\Schemas;

use App\Models\Project;
use App\Models\ProjectCategory;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\IconEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ProjectInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                // Project information
                Section::make(__('Project information'))
                    ->description(__('Basic project information'))
                    ->schema([

                        TextEntry::make('id')
                            ->label('ID'),

                        TextEntry::make('localized_title')
                            ->label(__('Project title'))
                            ->state(
                                fn (Project $record): string =>
                                    $record->translations
                                        ->firstWhere('locale', app()->getLocale())?->title
                                    ?? $record->translations
                                        ->firstWhere('locale', 'ru')?->title
                                    ?? $record->translations->first()?->title
                                    ?? __('Untitled')
                            ),

                        ImageEntry::make('featured_image')
                            ->label(__('Featured image'))
                            ->disk('public')
                            ->imageHeight(240)
                            ->columnSpanFull(),

                    ])
                    ->columns(2)
                    ->columnSpanFull(),

                // Project links
                Section::make(__('Project links'))
                    ->schema([

                        TextEntry::make('project_url')
                            ->label(__('Project URL'))
                            ->url(fn (Project $record) => $record->project_url)
                            ->openUrlInNewTab()
                            ->placeholder('—'),

                        TextEntry::make('github_url')
                            ->label('GitHub')
                            ->url(fn (Project $record) => $record->github_url)
                            ->openUrlInNewTab()
                            ->placeholder('—'),

                        TextEntry::make('figma_url')
                            ->label('Figma')
                            ->url(fn (Project $record) => $record->figma_url)
                            ->openUrlInNewTab()
                            ->placeholder('—'),

                    ])
                    ->columns(1)
                    ->columnSpanFull(),

                // Technologies
                Section::make(__('Project technologies'))
                    ->schema([

                        TextEntry::make('technologies')
                            ->label(__('Technologies used'))
                            ->badge()
                            ->color('info')
                            ->placeholder('—'),

                    ])
                    ->columnSpanFull(),

                // Categories
                Section::make(__('Project categories'))
                    ->schema([

                        TextEntry::make('localized_categories')
                            ->label(__('Categories'))
                            ->state(
                                fn (Project $record): array =>
                                    $record->categories
                                        ->map(
                                            fn (ProjectCategory $category): string =>
                                                $category->translations
                                                    ->firstWhere('locale', app()->getLocale())?->name
                                                ?? $category->translations
                                                    ->firstWhere('locale', 'ru')?->name
                                                ?? $category->slug
                                        )
                                        ->all()
                            )
                            ->badge()
                            ->color('primary')
                            ->placeholder('—'),

                    ])
                    ->columnSpanFull(),

                // Publication
                Section::make(__('Publication'))
                    ->schema([

                        TextEntry::make('status')
                            ->label(__('Status'))
                            ->badge()
                            ->formatStateUsing(
                                fn (string $state): string => match ($state) {
                                    'published' => __('Published status'),
                                    'draft' => __('Draft status'),
                                    default => $state,
                                }
                            )
                            ->color(
                                fn (string $state): string => match ($state) {
                                    'published' => 'success',
                                    'draft' => 'gray',
                                    default => 'warning',
                                }
                            ),

                        IconEntry::make('is_featured')
                            ->label(__('Featured project'))
                            ->boolean(),

                        TextEntry::make('sort_order')
                            ->label(__('Sort order')),

                    ])
                    ->columns(3)
                    ->columnSpanFull(),

                // Available translations
                Section::make(__('Project translations'))
                    ->schema([

                        TextEntry::make('available_languages')
                            ->label(__('Languages'))
                            ->state(
                                fn (Project $record): array =>
                                    $record->translations
                                        ->pluck('locale')
                                        ->map(fn (string $locale): string => strtoupper($locale))
                                        ->all()
                            )
                            ->badge()
                            ->color('success')
                            ->placeholder('—'),

                    ])
                    ->columnSpanFull(),

                // System information
                Section::make(__('System information'))
                    ->schema([

                        TextEntry::make('created_at')
                            ->label(__('Created at'))
                            ->dateTime('d.m.Y H:i'),

                        TextEntry::make('updated_at')
                            ->label(__('Updated at'))
                            ->dateTime('d.m.Y H:i'),

                    ])
                    ->columns(2)
                    ->columnSpanFull(),

            ]);
    }
}