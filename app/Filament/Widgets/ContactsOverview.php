<?php

namespace App\Filament\Widgets;

use App\Models\Contact;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class ContactsOverview extends BaseWidget
{
    protected static ?int $sort = 2;
    public function getStats(): array
    {
        return [
            Stat::make('Total Contacts', Contact::count())
                ->description('All contact submissions')
                ->descriptionIcon('heroicon-m-envelope')
                ->color('success'),
            
            Stat::make('Unread Contacts', Contact::where('is_read', false)->count())
                ->description('Require attention')
                ->descriptionIcon('heroicon-m-exclamation-circle')
                ->color('danger'),
            
            Stat::make('This Month', Contact::whereMonth('created_at', now()->month)->count())
                ->description('New contacts this month')
                ->descriptionIcon('heroicon-m-calendar')
                ->color('primary'),
        ];
    }
}