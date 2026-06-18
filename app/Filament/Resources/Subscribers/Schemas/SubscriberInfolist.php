<?php

namespace App\Filament\Resources\Subscribers\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class SubscriberInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('email')
                    ->label(__('filament.subscribers.email')),
                TextEntry::make('created_at')
                    ->label(__('filament.subscribers.subscribed_at'))
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->label(__('filament.content.updated_at'))
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}
