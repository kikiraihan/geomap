<?php

namespace App\Filament\Widgets;

use App\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class UserStatsWidget extends BaseWidget
{
    protected static ?int $sort = 4;

    protected function getStats(): array
    {
        $total = User::count();

        return [
            Stat::make('Total User', $total)
                ->description('Jumlah user terdaftar')
                ->descriptionIcon('heroicon-m-users')
                ->color('success'),
        ];
    }
}
