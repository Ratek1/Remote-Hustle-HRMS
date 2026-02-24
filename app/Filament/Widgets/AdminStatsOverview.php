<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\User;
use App\Models\Employee;
use App\Models\Performance;
use App\Models\Attendance;
use App\Models\Loan;
use App\Models\Leave;

class AdminStatsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        // Leave counts
        $pendingLeaves = Leave::where('status', 'pending')->count();
        $approvedLeaves = Leave::where('status', 'approved')->count();
        $rejectedLeaves = Leave::where('status', 'rejected')->count();
        $onLeaveToday = Leave::where('status', 'approved')
            ->whereDate('start_date', '<=', today())
            ->whereDate('end_date', '>=', today())
            ->count();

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
                ->descriptionIcon('heroicon-s-chart-bar')
                ->color('warning'),

            Stat::make('Attendance Records', Attendance::count())
                ->description('All attendance entries')
                ->descriptionIcon('heroicon-s-clock')
                ->color('danger'),

            Stat::make('Loans', Loan::count())
                ->description('All loans issued')
                ->descriptionIcon('heroicon-s-currency-dollar')
                ->color('danger'),

            // --- Leave Stats (added) ---
            // --- Leave Stats (added) ---
Stat::make('Pending Leaves', $pendingLeaves)
    ->description('Awaiting approval')
    ->descriptionIcon('heroicon-s-clock')
    ->color('success'), // Amber/Warning color

Stat::make('Approved Leaves', $approvedLeaves)
    ->description('Successfully approved')
    ->descriptionIcon('heroicon-s-check-circle')
    ->color('warning'), // Green / Success color

Stat::make('Rejected Leaves', $rejectedLeaves)
    ->description('Rejected applications')
    ->descriptionIcon('heroicon-s-x-circle')
    ->color('secondary'), // Red / Danger color

Stat::make('On Leave Today', $onLeaveToday)
    ->description('Currently on leave')
    ->descriptionIcon('heroicon-s-calendar')
    ->color('primary'), // Blue / Primary color
        ];
    }
}