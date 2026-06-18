<?php

namespace App\Filament\Resources\Contents\Schemas;

use App\Enums\TypeEnum;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class ContentInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                ImageEntry::make('image_path')
                    ->label(__('filament.content.image'))
                    ->disk('public')
                    ->placeholder('-'),
                TextEntry::make('title')
                    ->label(__('filament.content.title'))
                    ->placeholder('-'),
                TextEntry::make('sub_title')
                    ->label(__('filament.content.sub_title'))
                    ->placeholder('-'),
                TextEntry::make('description')
                    ->label(__('filament.content.description'))
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('index')
                    ->label(__('filament.content.index'))
                    ->numeric(),
                TextEntry::make('type')
                    ->label(__('filament.content.type'))
                    ->formatStateUsing(function (int $state): string {
                    $enum = TypeEnum::tryFrom($state);
                    return $enum ? __('filament.content_types.' . strtolower($enum->name)) : '-';
                }),
                TextEntry::make('created_at')
                    ->label(__('filament.content.created_at'))
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->label(__('filament.content.updated_at'))
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}
