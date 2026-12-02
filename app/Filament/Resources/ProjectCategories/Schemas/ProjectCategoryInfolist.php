<?php

namespace App\Filament\Resources\ProjectCategories\Schemas;

use App\Models\ProjectCategory;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ProjectCategoryInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make(__('Basic information'))
                    ->schema([
                        TextEntry::make('slug')
                            ->label(__('Category URL')),

                        IconEntry::make('is_active')
                            ->label(__('Active'))
                            ->boolean(),

                        TextEntry::make('sort_order')
                            ->label(__('Sort order'))
                            ->numeric(),

                        TextEntry::make('projects_count')
                            ->label(__('Projects count'))
                            ->state(fn (ProjectCategory $record): int => $record->projects()->count()),
                    ])
                    ->columns(2),

                Section::make(__('Translations'))
                    ->schema([
                        RepeatableEntry::make('translations')
                            ->label('')
                            ->schema([
                                TextEntry::make('locale')
                                    ->label(__('Language'))
                                    ->formatStateUsing(fn (string $state): string => match ($state) {
                                        'ru' => 'Русский',
                                        'ro' => 'Română',
                                        'en' => 'English',
                                        default => $state,
                                    }),

                                TextEntry::make('name')
                                    ->label(__('Category name')),

                                TextEntry::make('description')
                                    ->label(__('Category description'))
                                    ->placeholder(__('No description provided'))
                                    ->columnSpanFull(),
                            ])
                            ->columns(2),
                    ]),

                Section::make(__('System information'))
                    ->schema([
                        TextEntry::make('created_at')
                            ->label(__('Created at'))
                            ->dateTime('d.m.Y H:i')
                            ->placeholder('-'),

                        TextEntry::make('updated_at')
                            ->label(__('Updated at'))
                            ->dateTime('d.m.Y H:i')
                            ->placeholder('-'),
                    ])
                    ->columns(2),
            ]);
    }
}
