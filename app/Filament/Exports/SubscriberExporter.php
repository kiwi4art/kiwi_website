<?php

namespace App\Filament\Exports;

use App\Models\Subscriber;
use Filament\Actions\Exports\ExportColumn;
use Filament\Actions\Exports\Exporter;
use Filament\Actions\Exports\Models\Export;
use Illuminate\Support\Number;

class SubscriberExporter extends Exporter
{
    protected static ?string $model = Subscriber::class;

    public static function getColumns(): array
    {
        return [
            ExportColumn::make('email')
                ->label(__('filament.subscribers.email')),
            ExportColumn::make('created_at')
                ->label(__('filament.subscribers.subscribed_at')),
        ];
    }

    public static function getCompletedNotificationBody(Export $export): string
    {
        $body = __('filament.export.completed_subscribers', ['count' => Number::format($export->successful_rows)]);

        if ($failedRowsCount = $export->getFailedRowsCount()) {
            $body .= ' ' . __('filament.export.failed_rows', ['count' => Number::format($failedRowsCount)]);
        }

        return $body;
    }
}
