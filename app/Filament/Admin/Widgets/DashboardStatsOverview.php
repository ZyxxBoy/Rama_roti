<?php

namespace App\Filament\Admin\Widgets;

use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DashboardStatsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Produk', \App\Models\Product::count())
                ->description('Jumlah roti di katalog')
                ->descriptionIcon('heroicon-m-cube')
                ->color('success'),
            Stat::make('Total Pesanan', \App\Models\Order::count())
                ->description('Pesanan masuk')
                ->descriptionIcon('heroicon-m-shopping-bag')
                ->color('info'),
            Stat::make('Total Pendapatan', 'Rp ' . number_format(\App\Models\Order::sum('total_price'), 0, ',', '.'))
                ->description('Dari semua pesanan')
                ->descriptionIcon('heroicon-m-currency-dollar')
                ->color('primary'),
        ];
    }
}
