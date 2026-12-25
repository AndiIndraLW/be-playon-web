<?php

namespace App\Filament\Resources\ContactMessages\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class ContactMessageInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('name'),
                TextEntry::make('email')
                    ->copyable(),
                TextEntry::make('phone')
                    ->placeholder('-'),
                TextEntry::make('company')
                    ->label('Brand / Company')
                    ->placeholder('-'),
                TextEntry::make('event_scale')
                    ->label('Event Scale')
                    ->badge()
                    ->placeholder('-'),
                TextEntry::make('location')
                    ->placeholder('-'),
                TextEntry::make('services')
                    ->label('Selected Services')
                    ->badge()
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'new' => 'warning',
                        'read' => 'info',
                        'replied' => 'success',
                        default => 'gray',
                    }),
                TextEntry::make('created_at')
                    ->label('Submitted At')
                    ->dateTime(),
                TextEntry::make('message')
                    ->label('Project Brief / Message')
                    ->columnSpanFull(),
            ]);
    }
}
