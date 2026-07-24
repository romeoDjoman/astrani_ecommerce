<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\Order;
use App\Models\User;

class StatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        // Total Revenue for paid or delivered orders
        $totalRevenue = Order::whereIn('status', [
            \App\Enums\OrderStatus::Paid->value, 
            \App\Enums\OrderStatus::Delivered->value,
            \App\Enums\OrderStatus::Shipped->value,
            \App\Enums\OrderStatus::Preparing->value
        ])->sum('order_total');
        
        $totalOrders = Order::count();
        $totalUsers = User::count();

        return [
            Stat::make('Total Revenue', number_format($totalRevenue, 0, ',', ' ') . ' FCFA')
                ->description('Paid and processing orders')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->color('success'),
            Stat::make('Total Orders', $totalOrders),
            Stat::make('Total Users', $totalUsers),
        ];
    }
}
