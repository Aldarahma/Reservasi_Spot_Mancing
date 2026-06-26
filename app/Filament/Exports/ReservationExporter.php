<?php

namespace App\Filament\Exports;

use App\Models\Reservation;
use Filament\Actions\Exports\ExportColumn;
use Filament\Actions\Exports\Exporter;
use Filament\Actions\Exports\Models\Export;
use Illuminate\Support\Number;

class ReservationExporter extends Exporter
{
    protected static ?string $model = Reservation::class;

    public static function getColumns(): array
    {
        return [
            ExportColumn::make('id')
                ->label('ID'),
            ExportColumn::make('reservation_date'),
            ExportColumn::make('fishing_session_id'),
            ExportColumn::make('name'),
            ExportColumn::make('phone_number'),
            ExportColumn::make('participants_count'),
            ExportColumn::make('status'),
            ExportColumn::make('created_at'),
            ExportColumn::make('updated_at'),
            ExportColumn::make('total_price'),
            ExportColumn::make('payment_status'),
            ExportColumn::make('proof_of_payment'),
        ];
    }

    public static function getCompletedNotificationBody(Export $export): string
    {
        $body = 'Your reservation export has completed and ' . Number::format($export->successful_rows) . ' ' . str('row')->plural($export->successful_rows) . ' exported.';

        if ($failedRowsCount = $export->getFailedRowsCount()) {
            $body .= ' ' . Number::format($failedRowsCount) . ' ' . str('row')->plural($failedRowsCount) . ' failed to export.';
        }

        return $body;
    }
}
