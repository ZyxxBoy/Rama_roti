<?php

namespace App\Filament\Admin\Widgets;

use Filament\Widgets\ChartWidget;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;

class ProductsChart extends ChartWidget
{
    protected ?string $heading = 'Distribusi Penjualan Roti';
    protected static ?int $sort = 3;

    protected function getData(): array
    {
        $topProducts = OrderItem::select('product_id', DB::raw('SUM(quantity) as total_sold'))
            ->with('product')
            ->groupBy('product_id')
            ->orderByDesc('total_sold')
            ->limit(5)
            ->get();

        $labels = [];
        $data = [];

        foreach ($topProducts as $item) {
            $labels[] = $item->product ? $item->product->name : 'Produk Dihapus';
            $data[] = $item->total_sold;
        }

        return [
            'datasets' => [
                [
                    'label' => 'Total Terjual',
                    'data' => $data,
                    'backgroundColor' => [
                        '#f59e0b',
                        '#10b981',
                        '#3b82f6',
                        '#ef4444',
                        '#8b5cf6',
                    ],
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
