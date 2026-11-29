<?php

namespace App\Filament\Widgets;

use App\Models\Blog;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class BlogStatsWidget extends BaseWidget
{
    protected static ?int $sort = 2;

    protected function getStats(): array
    {
        $total     = Blog::count();
        $published = Blog::where('is_published', true)->count();
        $draft     = Blog::where('is_published', false)->count();

        return [
            Stat::make('Total Blog', $total)
                ->description('Semua artikel yang tersimpan')
                ->descriptionIcon('heroicon-m-document-text')
                ->color('primary'),

            Stat::make('Published', $published)
                ->description('Blog yang sudah tayang')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('success'),

            Stat::make('Draft', $draft)
                ->description('Blog yang belum dipublish')
                ->descriptionIcon('heroicon-m-pencil-square')
                ->color('warning'),
        ];
    }
}
