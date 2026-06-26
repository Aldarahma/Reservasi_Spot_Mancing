<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

use App\Models\Reservation;

class StatsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Pesanan Hari Ini', Reservation::whereDate('created_at', today())->count())
                ->description('Pemesanan masuk hari ini')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('success'),
            Stat::make('Pesanan Pending', Reservation::where('status', 'pending')->count())
                ->description('Belum dikonfirmasi')
                ->descriptionIcon('heroicon-m-clock')
                ->color('warning'),
            Stat::make('Total Pendapatan', 'Rp ' . number_format(Reservation::where('payment_status', 'Lunas')->sum('total_price'), 0, ',', '.'))
                ->description('Dari pesanan lunas')
                ->color('success'),
        ];
    }
}
