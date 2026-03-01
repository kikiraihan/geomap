<?php

namespace App\Filament\Widgets;

use App\Models\AdvertisementCard;
use App\Models\Blog;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class AdvertisementCardStatsWidget extends BaseWidget
{
    protected static ?int $sort = 3;

    protected function getStats(): array
    {
        $total        = AdvertisementCard::count();
        $blogsWithAds = Blog::has('advertisementCards')->count();
        $average      = $blogsWithAds > 0
            ? round($total / $blogsWithAds, 1)
            : 0;

        return [
            Stat::make('Total Ad Cards', $total)
                ->description('Semua advertisement card')
                ->descriptionIcon('heroicon-m-rectangle-stack')
                ->color('primary'),

            Stat::make('Blog dengan Ad Card', $blogsWithAds)
                ->description('Blog yang memiliki ad card')
                ->descriptionIcon('heroicon-m-link')
                ->color('info'),

            Stat::make('Rata-rata Card / Blog', $average)
                ->description('Rata-rata jumlah card per blog')
                ->descriptionIcon('heroicon-m-calculator')
                ->color('gray'),
        ];
    }
}
