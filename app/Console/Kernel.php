<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    protected $commands = [
        Commands\GenerateSitemap::class,
        Commands\CheckBrokenLinks::class,
        Commands\SeoAudit::class,
    ];

    protected function schedule(Schedule $schedule)
    {
        // Generate sitemap daily
        $schedule->command('sitemap:generate')->daily();
        
        // Check broken links weekly
        $schedule->command('links:check')->weekly();
        
        // Run SEO audit weekly
        $schedule->command('seo:audit')->weekly();
    }

    protected function commands()
    {
        $this->load(__DIR__.'/Commands');
        require base_path('routes/console.php');
    }
}