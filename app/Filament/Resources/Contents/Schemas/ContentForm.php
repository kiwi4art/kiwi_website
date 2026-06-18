<?php

namespace App\Filament\Resources\Contents\Schemas;

use App\Enums\TypeEnum;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Schema;

class ContentForm
{
    public static function configure(Schema $schema): Schema
    {
        $typeOptions = collect(TypeEnum::cases())->mapWithKeys(
            fn (TypeEnum $enum) => [$enum->value => __('filament.content_types.' . strtolower($enum->name))]
        )->all();

        return $schema
            ->components([
                TextInput::make('title')
                    ->label(__('filament.content.title'))
                    ->required()
                    ->maxLength(255),
                TextInput::make('sub_title')
                    ->label(__('filament.content.sub_title'))
                    ->maxLength(255),
                Textarea::make('description')
                    ->label(__('filament.content.description'))
                    ->columnSpanFull(),
                FileUpload::make('image_path')
                    ->label(__('filament.content.image'))
                    ->image()
                    ->directory('Image/Services')
                    ->disk('public')
                    ->visibility('public'),
                TextInput::make('index')
                    ->label(__('filament.content.index'))
                    ->required()
                    ->numeric()
                    ->default(0)
                    ->minValue(0),
                Select::make('type')
                    ->label(__('filament.content.type'))
                    ->required()
                    ->options($typeOptions),
            ]);
    }
}
