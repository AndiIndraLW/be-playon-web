<?php

namespace App\Filament\Resources\Services\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ServiceForm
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
                FileUpload::make('featured_image')
                    ->disk('public')
                    ->visibility('public')
                    ->image()
                    ->directory('services/featured')
                    ->columnSpanFull(),
                RichEditor::make('description')
                    ->columnSpanFull(),
                Section::make('Overview & Capabilities')
                    ->description('Manage the subtitle and capability cards displayed on the service detail page.')
                    ->schema([
                        Textarea::make('overview_subtitle')
                            ->label('Subtitle')
                            ->placeholder('Enter the overview & capabilities subtitle...')
                            ->rows(3)
                            ->columnSpanFull(),
                        Repeater::make('capabilities')
                            ->label('Capability Cards')
                            ->schema([
                                FileUpload::make('image')
                                    ->label('Card Image')
                                    ->disk('public')
                                    ->visibility('public')
                                    ->image()
                                    ->directory('services/capabilities')
                                    ->columnSpanFull(),
                                TextInput::make('title')
                                    ->label('Card Title')
                                    ->required()
                                    ->maxLength(255),
                                Textarea::make('description')
                                    ->label('Card Description')
                                    ->rows(3)
                                    ->required(),
                            ])
                            ->collapsible()
                            ->reorderable()
                            ->addActionLabel('Add capability card')
                            ->itemLabel(fn (array $state): ?string => $state['title'] ?? 'Capability Card')
                            ->columnSpanFull(),
                    ])
                    ->columnSpanFull(),
                Section::make('Production Showcase')
                    ->description('Upload and reorder images displayed in the Production Showcase slider on the service detail page.')
                    ->schema([
                        FileUpload::make('gallery')
                            ->label('Showcase Images')
                            ->helperText('Upload one or more images for the Production Showcase slider. Drag to reorder.')
                            ->disk('public')
                            ->visibility('public')
                            ->multiple()
                            ->image()
                            ->reorderable()
                            ->appendFiles()
                            ->openable()
                            ->downloadable()
                            ->directory('services/gallery')
                            ->columnSpanFull(),
                    ])
                    ->columnSpanFull(),
            ]);
    }
}
