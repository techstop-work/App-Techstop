<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class CheckBrokenLinks extends Command
{
    protected $signature = 'links:check';
    protected $description = 'Check for broken links on the website';

    public function handle()
    {
        $baseUrl = config('app.url');
        $urls = [
            $baseUrl . '/',
            $baseUrl . '/services',
            $baseUrl . '/about',
            $baseUrl . '/blog',
            $baseUrl . '/contact',
            $baseUrl . '/privacy-policy',
            $baseUrl . '/terms-conditions',
        ];

        $brokenLinks = [];

        foreach ($urls as $url) {
            try {
                $response = Http::timeout(10)->get($url);
                if ($response->status() >= 400) {
                    $brokenLinks[] = ['url' => $url, 'status' => $response->status()];
                    $this->error("Broken link: {$url} (Status: {$response->status()})");
                } else {
                    $this->info("OK: {$url}");
                }
            } catch (\Exception $e) {
                $brokenLinks[] = ['url' => $url, 'error' => $e->getMessage()];
                $this->error("Error checking {$url}: " . $e->getMessage());
            }
        }

        if (empty($brokenLinks)) {
            $this->info('No broken links found!');
        } else {
            Log::warning('Broken links detected', $brokenLinks);
        }
    }
}