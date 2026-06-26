<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;

use App\Models\Reservation;
use Flowframe\Trend\Trend;
use Flowframe\Trend\TrendValue;

class ReservationsChart extends ChartWidget
{
    protected ?string $heading = 'Grafik Pemesanan (7 Hari Terakhir)';

    protected function getData(): array
    {
        $data = Trend::model(Reservation::class)
            ->between(
                start: now()->subDays(6),
                end: now(),
            )
            ->perDay()
            ->count();

        return [
            'datasets' => [
                [
                    'label' => 'Pemesanan Masuk',
                    'data' => $data->map(fn (TrendValue $value) => $value->aggregate),
                    'backgroundColor' => '#06b6d4',
                    'borderColor' => '#06b6d4',
                ],
            ],
            'labels' => $data->map(fn (TrendValue $value) => \Carbon\Carbon::parse($value->date)->format('D, d M')),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
