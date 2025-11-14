<?php

namespace App\Filament\Widgets;

use App\Models\Post;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class PostsOverview extends BaseWidget
{
    protected static ?int $sort = 1;
    public function getStats(): array
    {
        $totalViews = Post::sum('views');
        $avgViews = Post::where('views', '>', 0)->avg('views');
        
        return [
            Stat::make('Total Posts', Post::count())
                ->description('All blog posts')
                ->descriptionIcon('heroicon-m-document-text')
                ->color('success'),
            
            Stat::make('Published Posts', Post::where('is_published', true)->count())
                ->description('Live on website')
                ->descriptionIcon('heroicon-m-eye')
                ->color('primary'),
            
            Stat::make('Featured Posts', Post::where('is_featured', true)->count())
                ->description('Highlighted articles')
                ->descriptionIcon('heroicon-m-star')
                ->color('warning'),
            
            Stat::make('Total Views', number_format($totalViews))
                ->description('All-time page views')
                ->descriptionIcon('heroicon-m-chart-bar')
                ->color('info'),
            
            Stat::make('Avg Views', number_format($avgViews ?: 0))
                ->description('Per published post')
                ->descriptionIcon('heroicon-m-presentation-chart-line')
                ->color('gray'),
            
            Stat::make('Draft Posts', Post::where('is_published', false)->count())
                ->description('Unpublished drafts')
                ->descriptionIcon('heroicon-m-pencil')
                ->color('danger'),
        ];
    }
}