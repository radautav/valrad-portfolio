<?php

namespace App\Filament\Resources\ProjectCategories\Schemas;

use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ProjectCategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('slug')
                    ->label(__('Category URL'))
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(255),

                Repeater::make('translations')
                    ->label(__('Category translations'))
                    ->relationship()
                    ->schema([
                        Select::make('locale')
                            ->label(__('Language'))
                            ->options([
                                'ru' => 'Русский',
                                'ro' => 'Română',
                                'en' => 'English',
                            ])
                            ->required(),

                        TextInput::make('name')
                            ->label(__('Category name'))
                            ->required()
                            ->maxLength(255),

                        Textarea::make('description')
                            ->label(__('Category description'))
                            ->rows(3),
                    ])
                    ->columns(2)
                    ->defaultItems(3)
                    ->minItems(3)
                    ->maxItems(3)
                    ->addable(false)
                    ->deletable(false)
                    ->reorderable(false)
                    ->columnSpanFull(),

                Toggle::make('is_active')
                    ->label(__('Active category'))
                    ->default(true),

                TextInput::make('sort_order')
                    ->label(__('Sort order'))
                    ->numeric()
                    ->default(0),
            ]);
    }
}
