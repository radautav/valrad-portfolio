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
                Section::make('Основная информация')
                    ->schema([
                        TextEntry::make('slug')
                            ->label('URL категории'),

                        IconEntry::make('is_active')
                            ->label('Активна')
                            ->boolean(),

                        TextEntry::make('sort_order')
                            ->label('Порядок отображения')
                            ->numeric(),

                        TextEntry::make('projects_count')
                            ->label('Количество проектов')
                            ->state(fn (ProjectCategory $record): int => $record->projects()->count()),
                    ])
                    ->columns(2),

                Section::make('Переводы')
                    ->schema([
                        RepeatableEntry::make('translations')
                            ->label('')
                            ->schema([
                                TextEntry::make('locale')
                                    ->label('Язык')
                                    ->formatStateUsing(fn (string $state): string => match ($state) {
                                        'ru' => 'Русский',
                                        'ro' => 'Română',
                                        'en' => 'English',
                                        default => $state,
                                    }),

                                TextEntry::make('name')
                                    ->label('Название'),

                                TextEntry::make('description')
                                    ->label('Описание')
                                    ->placeholder('Описание не указано')
                                    ->columnSpanFull(),
                            ])
                            ->columns(2),
                    ]),

                Section::make('Даты')
                    ->schema([
                        TextEntry::make('created_at')
                            ->label('Создана')
                            ->dateTime('d.m.Y H:i')
                            ->placeholder('-'),

                        TextEntry::make('updated_at')
                            ->label('Обновлена')
                            ->dateTime('d.m.Y H:i')
                            ->placeholder('-'),
                    ])
                    ->columns(2),
            ]);
    }
}
