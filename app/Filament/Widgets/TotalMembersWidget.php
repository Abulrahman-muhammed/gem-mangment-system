<?php

namespace App\Filament\Widgets;

use App\Models\Member;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class TotalMembersWidget extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        return [
            Stat::make('Total Members', Member::total_members())
                ->description('Total members registered in the system')
                ->descriptionIcon('heroicon-o-users')
                ->color('primary'),

            Stat::make('Total Male Members', Member::genderCount('male'))
                ->description('Total male members registered in the system')
                ->descriptionIcon('heroicon-o-user')
                ->color('info'),

            Stat::make('Total Female Members', Member::genderCount('female'))
                ->description('Total female members registered in the system')
                ->descriptionIcon('heroicon-o-user')
                ->color('warning'),
        ];
    }
}