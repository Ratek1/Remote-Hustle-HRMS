<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\User;
use App\Models\Employee;
use App\Models\Performance;
use App\Models\Attendance;
use App\Models\Loan;

class AdminStatsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Users', User::count())
                ->description('All registered users')
                ->descriptionIcon('heroicon-s-users')
                ->color('primary'),

            Stat::make('Employees', Employee::count())
                ->description('All employees in system')
                ->descriptionIcon('heroicon-s-user-group')
                ->color('success'),

            Stat::make('Performance Records', Performance::count())
                ->description('Total performance entries')
                ->descriptionIcon('heroicon-s-chart-bar') // reliable icon
                ->color('warning'),

            Stat::make('Attendance Records', Attendance::count())
                ->description('All attendance entries')
                ->descriptionIcon('heroicon-s-clock')
                ->color('secondary'),

            Stat::make('Loans', Loan::count())
                ->description('All loans issued')
                ->descriptionIcon('heroicon-s-currency-dollar')
                ->color('danger'),
        ];
    }
}