<?php

namespace App\Filament\Widgets;

use App\Models\Subscription;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class TotalSubscriptionsPaidAmount extends StatsOverviewWidget
{
    protected static ?int $sort = 2;

    protected function getStats(): array
    {
        return [
            Stat::make('Total Paid (All Time)', number_format(Subscription::paidAmount(), 2) . ' EGP')
                ->description('All time subscriptions revenue')
                ->descriptionIcon('heroicon-o-banknotes')
                ->color('success'),

            Stat::make('This Year', number_format(Subscription::paidAmount('year'), 2) . ' EGP')
                ->description('Revenue this year')
                ->descriptionIcon('heroicon-o-calendar')
                ->color('primary'),

            Stat::make('This Month', number_format(Subscription::paidAmount('month'), 2) . ' EGP')
                ->description('Revenue this month')
                ->descriptionIcon('heroicon-o-calendar-days')
                ->color('info'),

            Stat::make('This Week', number_format(Subscription::paidAmount('week'), 2) . ' EGP')
                ->description('Revenue this week')
                ->descriptionIcon('heroicon-o-clock')
                ->color('warning'),

            Stat::make('Today', number_format(Subscription::paidAmount('day'), 2) . ' EGP')
                ->description('Revenue today')
                ->descriptionIcon('heroicon-o-sun')
                ->color('danger'),
        ];
    }
}