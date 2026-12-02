<?php

namespace App\Filament\Widgets;

use App\Models\Project;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;
use Filament\Tables\Columns\ImageColumn;
use Filament\Actions\EditAction;
use Filament\Tables\Filters\SelectFilter;

class LatestProjects extends TableWidget
{
    protected static ?string $heading = 'Последние проекты';

    protected int|string|array $columnSpan = [
        'default' => 1,
        'md' => 2,
        'xl' => 4,
    ];


    public function table(Table $table): Table
    {
        /** @var Builder<Project> $query */
        $latestProjectIds = Project::query()
            ->select('id')
            ->orderByDesc('created_at')
            ->limit(5);

        $query = Project::query()
            ->joinSub($latestProjectIds, 'latest_projects', 'latest_projects.id', '=', 'projects.id')
            ->select('projects.*')
            ->with('translations');

        return $table
            ->query($query)
            ->columns([
                ImageColumn::make('featured_image')
                    ->label('Изображение')
                    ->disk('public')
                    ->square()
                    ->size(60),

                TextColumn::make('title')
                    ->label('Название проекта')
                    ->getStateUsing(function (Project $record): string {
                        $translation = $record->translations
                            ->firstWhere('locale', app()->getLocale());

                        return $translation?->title
                            ?? $record->translations->first()?->title
                            ?? 'Без названия';
                    })
                    ->searchable(
                        query: function (Builder $query, string $search): Builder {
                            return $query->whereHas('translations', function (Builder $query) use ($search) {
                                $query->where('title', 'like', "%{$search}%");
                            });
                        }
                    )
                    ->sortable(
                        query: function (Builder $query, string $direction): Builder {
                            return $query->orderBy(
                                \Illuminate\Support\Facades\DB::table('project_translations')
                                    ->select('title')
                                    ->whereColumn('project_translations.project_id', 'projects.id')
                                    ->where('locale', app()->getLocale())
                                    ->limit(1),
                                $direction
                            );
                        }
                    ),

                TextColumn::make('status')
                    ->label('Статус')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'published' => 'success',
                        'draft' => 'warning',
                        default => 'gray',
                    }),

                TextColumn::make('created_at')
                    ->label('Дата создания')
                    ->dateTime('d.m.Y H:i')
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('status')
                    ->label('Статус проекта')
                    ->options([
                        'published' => 'Опубликовано',
                        'draft' => 'Черновик',
                    ]),
            ])
            ->recordActions([
                EditAction::make()
                    ->label('Редактировать')
                    ->icon('heroicon-o-pencil-square')
                    ->url(fn(Project $record): string => \App\Filament\Resources\Projects\ProjectResource::getUrl('edit', [
                        'record' => $record,
                    ])),
            ])
            ->paginated(false);
    }

}
