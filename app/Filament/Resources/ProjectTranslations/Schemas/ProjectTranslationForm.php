<?php

namespace App\Filament\Resources\ProjectTranslations\Schemas;

use App\Models\Project;
use App\Models\ProjectTranslation;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\RichEditor;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProjectTranslationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                Section::make(__('Project'))
                    ->description(__('Main project and translation language'))
                    ->schema([

                        Select::make('project_id')
                            ->label(__('Project'))
                            ->options(fn() => Project::with('translations')
                                ->get()
                                ->mapWithKeys(fn($project) => [
                                    $project->id => $project->translations
                                        ->firstWhere('locale', app()->getLocale())?->title
                                        ?? $project->translations->firstWhere('locale', 'ru')?->title
                                        ?? $project->translations->first()?->title
                                        ?? __('Project') . ' #' . $project->id,
                                ]))
                            ->default(fn() => request()->query('project_id'))
                            ->disabled(fn(?ProjectTranslation $record): bool => $record !== null)
                            ->dehydrated()
                            ->searchable()
                            ->required(),


                        Select::make('locale')
                            ->label(__('Language'))
                            ->options(function (Get $get, ?ProjectTranslation $record): array {
                                $options = [
                                    'ru' => 'Русский',
                                    'ro' => 'Română',
                                    'en' => 'English',
                                ];

                                $projectId = $get('project_id');

                                if (!$projectId) {
                                    return $options;
                                }

                                $usedLocales = ProjectTranslation::query()
                                    ->where('project_id', $projectId)
                                    ->when(
                                        $record,
                                        fn($query) => $query->whereKeyNot($record->getKey())
                                    )
                                    ->pluck('locale')
                                    ->all();

                                return array_diff_key($options, array_flip($usedLocales));
                            })
                            ->default(fn() => request()->query('locale'))
                            ->disabled(
                                fn(?ProjectTranslation $record): bool =>
                                    $record !== null || request()->has('locale')
                            )
                            ->dehydrated()
                            ->required(),

                    ])
                    ->columns(2),

                Section::make(__('Translation'))
                    ->description(__('Project content in the selected language'))
                    ->schema([


                        TextInput::make('title')
                            ->label(__('Project title'))
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(function (?string $state, Get $get, Set $set, ?ProjectTranslation $record): void {
                                $baseSlug = Str::slug($state ?? '');

                                if (blank($baseSlug)) {
                                    $set('slug', '');
                                    $set('seo_title', $state);
                                    return;
                                }

                                $locale = $get('locale');
                                $slug = $baseSlug;
                                $counter = 2;

                                while (
                                    ProjectTranslation::query()
                                        ->where('locale', $locale)
                                        ->where('slug', $slug)
                                        ->when(
                                            $record,
                                            fn($query) => $query->whereKeyNot($record->getKey())
                                        )
                                        ->exists()
                                ) {
                                    $slug = $baseSlug . '-' . $counter;
                                    $counter++;
                                }

                                $set('slug', $slug);
                                $set('seo_title', $state);

                                $set(
                                    'canonical_url',
                                    url('/' . $locale . '/portfolio/' . $slug)
                                );
                            }),

                        TextInput::make('slug')
                            ->label('URL (Slug)')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(function (?string $state, Get $get, Set $set): void {
                                $locale = $get('locale');

                                if (blank($state) || blank($locale)) {
                                    return;
                                }

                                $set(
                                    'canonical_url',
                                    url('/' . $locale . '/portfolio/' . $state)
                                );
                            })
                            ->rules(fn(Get $get, ?ProjectTranslation $record): array => [
                                tap(
                                    Rule::unique('project_translations', 'slug')
                                        ->where('locale', $get('locale')),
                                    fn($rule) => $record
                                        ? $rule->ignore($record->getKey())
                                        : null,
                                ),
                            ]),

                        Textarea::make('short_description')
                            ->label(__('Short description'))
                            ->rows(3)
                            ->live(onBlur: true)
                            ->afterStateUpdated(function (?string $state, Get $get, Set $set): void {
                                if (blank($get('seo_description'))) {
                                    $set('seo_description', Str::limit(strip_tags($state ?? ''), 160));
                                }
                            })
                            ->columnSpanFull(),
                        RichEditor::make('description')
                            ->label(__('Project description'))
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                Section::make('SEO')
                    ->description(__('Search engine optimization'))
                    ->schema([

                        TextInput::make('seo_title')
                            ->label(__('SEO Title'))
                            ->maxLength(255),

                        Textarea::make('seo_description')
                            ->label(__('SEO Description'))
                            ->rows(3)
                            ->columnSpanFull(),

                        TextInput::make('canonical_url')
                            ->label(__('Canonical URL'))
                            ->url()
                            ->maxLength(2048)
                            ->live()
                            ->placeholder('https://example.com/ru/portfolio/project-name')
                            ->columnSpanFull(),

                    ])
                    ->columns(2),

            ]);
    }
}
