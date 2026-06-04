<?php

namespace App\Filament\Widgets;

use App\Models\User;
use App\Models\Payment;
use App\Models\ServiceRequest;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        return [
            Stat::make('Total Users', User::count())
                ->description('Registered accounts')
                ->color('primary'),
                
            Stat::make('Pending Payments', Payment::where('status', 'pending')->count())
                ->description('Awaiting verification')
                ->color('warning'),
                
            Stat::make('Total Revenue', '$' . number_format(Payment::where('status', 'approved')->sum('amount'), 2))
                ->description('Approved payments')
                ->color('success'),
                
            Stat::make('Service Requests', ServiceRequest::where('status', 'open')->count())
                ->description('Open requests needing attention')
                ->color('danger'),
        ];
    }
}
