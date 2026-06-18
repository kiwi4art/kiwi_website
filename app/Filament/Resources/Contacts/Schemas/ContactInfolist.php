<?php

namespace App\Filament\Resources\Contacts\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class ContactInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('name')
                    ->label(__('filament.contacts.name')),
                TextEntry::make('email')
                    ->label(__('filament.contacts.email')),
                TextEntry::make('phone_number')
                    ->label(__('filament.contacts.phone_number')),
                TextEntry::make('subject')
                    ->label(__('filament.contacts.subject')),
                TextEntry::make('message')
                    ->label(__('filament.contacts.message'))
                    ->columnSpanFull(),
                TextEntry::make('created_at')
                    ->label(__('filament.contacts.received_at'))
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->label(__('filament.content.updated_at'))
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}
