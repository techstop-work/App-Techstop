<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Jobs\GenerateSitemapJob;
use App\Jobs\CheckBrokenLinksJob;
use App\Jobs\SeoAuditJob;
use Carbon\Carbon;

class ScheduleSeoJobs extends Command
{
    protected $signature = 'seo:schedule';
    protected $description = 'Schedule SEO automation jobs';

    public function handle()
    {
        // Schedule sitemap generation daily at midnight
        GenerateSitemapJob::dispatch()->delay(Carbon::now()->addDay()->startOfDay());
        
        // Schedule broken link check weekly on Sunday at 2 AM
        CheckBrokenLinksJob::dispatch()->delay(Carbon::now()->next(Carbon::SUNDAY)->setTime(2, 0));
        
        // Schedule SEO audit weekly on Monday at 3 AM
        SeoAuditJob::dispatch()->delay(Carbon::now()->next(Carbon::MONDAY)->setTime(3, 0));
        
        $this->info('SEO jobs scheduled successfully!');
        $this->info('- Sitemap: Daily at midnight');
        $this->info('- Broken links: Weekly on Sunday at 2 AM');
        $this->info('- SEO audit: Weekly on Monday at 3 AM');
    }
}