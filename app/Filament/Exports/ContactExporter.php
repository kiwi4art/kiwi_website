<?php

namespace App\Filament\Exports;

use App\Models\Contact;
use Filament\Actions\Exports\ExportColumn;
use Filament\Actions\Exports\Exporter;
use Filament\Actions\Exports\Models\Export;
use Illuminate\Support\Number;

class ContactExporter extends Exporter
{
    protected static ?string $model = Contact::class;

    public static function getColumns(): array
    {
        return [
            ExportColumn::make('name')
                ->label(__('filament.contacts.name')),
            ExportColumn::make('email')
                ->label(__('filament.contacts.email')),
            ExportColumn::make('phone_number')
                ->label(__('filament.contacts.phone_number')),
            ExportColumn::make('subject')
                ->label(__('filament.contacts.subject')),
            ExportColumn::make('message')
                ->label(__('filament.contacts.message')),
            ExportColumn::make('created_at')
                ->label(__('filament.contacts.received_at')),
        ];
    }

    public static function getCompletedNotificationBody(Export $export): string
    {
        $body = __('filament.export.completed_contacts', ['count' => Number::format($export->successful_rows)]);

        if ($failedRowsCount = $export->getFailedRowsCount()) {
            $body .= ' ' . __('filament.export.failed_rows', ['count' => Number::format($failedRowsCount)]);
        }

        return $body;
    }
}
