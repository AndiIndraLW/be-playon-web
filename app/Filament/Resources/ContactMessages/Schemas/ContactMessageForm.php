<?php

namespace App\Filament\Resources\ContactMessages\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ContactMessageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required()
                    ->maxLength(100),
                TextInput::make('email')
                    ->email()
                    ->required()
                    ->maxLength(255),
                TextInput::make('phone')
                    ->tel()
                    ->maxLength(50),
                TextInput::make('company')
                    ->label('Brand / Company')
                    ->maxLength(150),
                TextInput::make('event_scale')
                    ->label('Event Scale')
                    ->maxLength(50),
                TextInput::make('location')
                    ->maxLength(120),
                TagsInput::make('services')
                    ->label('Selected Services')
                    ->columnSpanFull(),
                Select::make('status')
                    ->options([
                        'new' => 'New',
                        'read' => 'Read',
                        'replied' => 'Replied',
                    ])
                    ->default('new')
                    ->required(),
                Textarea::make('message')
                    ->label('Project Brief / Message')
                    ->required()
                    ->rows(5)
                    ->columnSpanFull(),
            ]);
    }
}
