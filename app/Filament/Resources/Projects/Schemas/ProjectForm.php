<?php

namespace App\Filament\Resources\Projects\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ProjectForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->required()
                    ->maxLength(255)
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn ($state, callable $set) => $set('slug', Str::slug($state))),
                TextInput::make('slug')
                    ->required()
                    ->maxLength(255),
                TextInput::make('sub_title')
                    ->maxLength(255),
                TextInput::make('year')
                    ->numeric()
                    ->default(date('Y')),
                Toggle::make('is_highlight')
                    ->label('Highlight')
                    ->helperText('Display this project in the highlight section on the homepage (max 6 active; activating a 7th automatically deactivates the oldest).')
                    ->default(false),
                Toggle::make('is_featured')
                    ->label('Featured')
                    ->helperText('Display this project in the featured section on the works page (only 1 active; activating another automatically deactivates the previous one).')
                    ->default(false),
                Select::make('tags')
                    ->label('Tags')
                    ->relationship('tags', 'name')
                    ->multiple()
                    ->preload()
                    ->searchable()
                    ->createOptionForm([
                        TextInput::make('name')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn (?string $state, callable $set) => $set('slug', Str::slug((string) $state))),
                        TextInput::make('slug')
                            ->required()
                            ->maxLength(255)
                            ->unique('tags', 'slug'),
                    ])
                    ->columnSpanFull(),
                FileUpload::make('featured_image')
                    ->disk('public')
                    ->visibility('public')
                    ->image()
                    ->directory('projects/featured')
                    ->columnSpanFull(),
                FileUpload::make('gallery')
                    ->disk('public')
                    ->visibility('public')
                    ->multiple()
                    ->image()
                    ->directory('projects/gallery')
                    ->columnSpanFull(),
                RichEditor::make('description')
                    ->columnSpanFull(),
            ]);
    }
}
