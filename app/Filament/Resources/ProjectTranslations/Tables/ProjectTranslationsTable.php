<?php

namespace App\Filament\Resources\ProjectTranslations\Tables;

use Filament\Tables\Columns\TextColumn;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;

class ProjectTranslationsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('project.id')
                    ->label(__('Project ID'))
                    ->sortable(),

                TextColumn::make('title')
                    ->label(__('Project title'))
                    ->searchable()
                    ->sortable(),

                TextColumn::make('locale')
                    ->label(__('Language'))
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => strtoupper($state)),

                TextColumn::make('slug')
                    ->label('URL (Slug)')
                    ->searchable(),

                TextColumn::make('updated_at')
                    ->label(__('Updated at'))
                    ->dateTime('d.m.Y H:i')
                    ->sortable(),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
