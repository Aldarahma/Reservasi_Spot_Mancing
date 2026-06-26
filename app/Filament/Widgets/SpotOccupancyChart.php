<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use App\Models\Reservation;
use App\Models\Spot;
use Illuminate\Support\Facades\DB;

class SpotOccupancyChart extends ChartWidget
{
    protected static ?int $sort = 4;
    protected ?string $heading = 'Okupansi Lapak (All Time)';

    protected function getData(): array
    {
        $spots = Spot::all();
        $labels = [];
        $data = [];
        $backgroundColors = [];

        // Simple color palette
        $colors = ['#3b82f6', '#ef4444', '#10b981', '#f59e0b', '#8b5cf6', '#ec4899', '#14b8a6'];

        foreach ($spots as $index => $spot) {
            $labels[] = $spot->nama_lapak;
            $data[] = Reservation::where('spot_id', $spot->id)
                ->whereIn('status', ['confirmed', 'pending'])
                ->count();
            $backgroundColors[] = $colors[$index % count($colors)];
        }

        return [
            'datasets' => [
                [
                    'label' => 'Total Pemesanan',
                    'data' => $data,
                    'backgroundColor' => $backgroundColors,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
