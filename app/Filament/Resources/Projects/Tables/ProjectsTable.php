<?php

namespace App\Filament\Resources\Projects\Tables;

use App\Models\Project;
use App\Filament\Resources\ProjectTranslations\ProjectTranslationResource;
use Illuminate\Support\HtmlString;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ProjectsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn($query) => $query->with('translations'))
            ->columns([
                TextColumn::make('id')
                    ->label('ID')
                    ->sortable(),

                TextColumn::make('title')
                    ->label(__('Project title'))
                    ->state(
                        fn(Project $record): string =>
                            $record->translations->firstWhere('locale', app()->getLocale())?->title
                            ?? $record->translations->firstWhere('locale', 'ru')?->title
                            ?? $record->translations->first()?->title
                            ?? __('Untitled')
                    ),

                TextColumn::make('languages')
                    ->label(__('Languages'))
                    ->state(function (Project $record): HtmlString {
                        $locales = [
                            'ru' => 'RU',
                            'ro' => 'RO',
                            'en' => 'EN',
                        ];

                        $links = [];

                        foreach ($locales as $locale => $label) {
                            $translation = $record->translations
                                ->firstWhere('locale', $locale);

                            if ($translation) {
                                $url = ProjectTranslationResource::getUrl('edit', [
                                    'record' => $translation->id,
                                ]);

                                $links[] = '<a href="' . $url . '" class="fi-badge fi-color-info fi-size-sm">'
                                    . $label .
                                    '</a>';
                            } else {
                                $url = ProjectTranslationResource::getUrl('create', [
                                    'project_id' => $record->id,
                                    'locale' => $locale,
                                ]);

                                $links[] = '<a href="' . $url . '" class="fi-badge fi-color-gray fi-size-sm">'
                                    . '+ ' . $label .
                                    '</a>';
                            }
                        }

                        return new HtmlString(implode(' ', $links));
                    })
                    ->html(),

                TextColumn::make('status')
                    ->label(__('Status'))
                    ->badge()
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        'published' => __('Published status'),
                        'draft' => __('Draft status'),
                        default => $state,
                    })
                    ->color(fn(string $state): string => match ($state) {
                        'published' => 'success',
                        'draft' => 'gray',
                        default => 'warning',
                    }),

                IconColumn::make('is_featured')
                    ->label(__('Featured project'))
                    ->boolean(),

                TextColumn::make('sort_order')
                    ->label(__('Sort order'))
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label(__('Created at'))
                    ->dateTime('d.m.Y')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label(__('Status'))
                    ->options([
                        'draft' => __('Draft status'),
                        'published' => __('Published status'),
                    ]),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
