<?php

namespace App\Filament\Resources\ProjectCategories\Tables;

use App\Models\ProjectCategory;
use App\Models\ProjectCategoryTranslation;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ProjectCategoriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query
                ->with('translations')
                ->withCount('projects')
            )
            ->columns([
                TextColumn::make('name')
                    ->label(__('Category name'))
                    ->state(function (ProjectCategory $record): string {
                        return $record->translations
                            ->firstWhere('locale', app()->getLocale())?->name
                            ?? $record->translations
                                ->firstWhere('locale', 'ru')?->name
                            ?? $record->slug;
                    })
                    ->searchable(query: function (Builder $query, string $search): Builder {
                        return $query->whereHas('translations', function (Builder $query) use ($search) {
                            $query->where('locale', app()->getLocale())
                                ->where('name', 'like', "%{$search}%");
                        });
                    })
                    ->sortable(query: function (Builder $query, string $direction): Builder {
                        return $query->orderBy(
                            ProjectCategoryTranslation::query()
                                ->select('name')
                                ->whereColumn(
                                    'project_category_translations.project_category_id',
                                    'project_categories.id'
                                )
                                ->where('locale', app()->getLocale())
                                ->limit(1),
                            $direction
                        );
                    }),

                TextColumn::make('slug')
                    ->label('URL')
                    ->searchable(),

                TextColumn::make('projects_count')
                    ->label(__('Projects'))
                    ->sortable(),

                IconColumn::make('is_active')
                    ->label(__('Active'))
                    ->boolean(),

                TextColumn::make('sort_order')
                    ->label(__('Sort order'))
                    ->numeric()
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label(__('Created at'))
                    ->dateTime('d.m.Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('updated_at')
                    ->label(__('Updated at'))
                    ->dateTime('d.m.Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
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
