<?php

namespace App\Filament\Resources\Contents\Tables;

use App\Enums\TypeEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ContentsTable
{
    private static function typeOptions(): array
    {
        return collect(TypeEnum::cases())->mapWithKeys(
            fn (TypeEnum $enum) => [$enum->value => __('filament.content_types.' . strtolower($enum->name))]
        )->all();
    }

    private static function typeLabel(TypeEnum $enum): string
    {
        return __('filament.content_types.' . strtolower($enum->name));
    }

    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image_path')
                    ->label(__('filament.content.image'))
                    ->disk('public')
                    ->toggleable(),
                TextColumn::make('title')
                    ->label(__('filament.content.title'))
                    ->searchable()
                    ->sortable(),
                TextColumn::make('sub_title')
                    ->label(__('filament.content.sub_title'))
                    ->searchable()
                    ->toggleable(),
                TextColumn::make('index')
                    ->label(__('filament.content.index'))
                    ->numeric()
                    ->sortable(),
                TextColumn::make('type')
                    ->label(__('filament.content.type'))
                    ->formatStateUsing(fn (int $state): string => self::typeLabel(TypeEnum::tryFrom($state) ?? TypeEnum::SERVICE))
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label(__('filament.content.created_at'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->label(__('filament.content.updated_at'))
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('type')
                    ->label(__('filament.content.type'))
                    ->options(self::typeOptions()),
            ])
            ->modifyQueryUsing(fn ($query) => $query->orderBy('index'))
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
