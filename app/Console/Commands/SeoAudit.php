<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\SeoMetric;
use Illuminate\Support\Facades\Http;

class SeoAudit extends Command
{
    protected $signature = 'seo:audit';
    protected $description = 'Run SEO audit on website pages';

    public function handle()
    {
        $baseUrl = config('app.url');
        $pages = [
            $baseUrl . '/',
            $baseUrl . '/services',
            $baseUrl . '/about',
            $baseUrl . '/contact',
        ];

        foreach ($pages as $url) {
            $this->auditPage($url);
        }

        $this->info('SEO audit completed!');
    }

    private function auditPage($url)
    {
        try {
            $startTime = microtime(true);
            $response = Http::get($url);
            $loadTime = microtime(true) - $startTime;

            $html = $response->body();
            
            // Parse HTML for SEO metrics
            $titleLength = $this->getTitleLength($html);
            $metaDescLength = $this->getMetaDescriptionLength($html);
            $h1Count = substr_count(strtolower($html), '<h1');
            $internalLinks = $this->countInternalLinks($html);
            $externalLinks = $this->countExternalLinks($html);
            $imagesWithoutAlt = $this->countImagesWithoutAlt($html);

            // Calculate SEO score
            $score = $this->calculateSeoScore($titleLength, $metaDescLength, $h1Count, $imagesWithoutAlt);

            SeoMetric::updateOrCreate(
                ['page_url' => $url],
                [
                    'title_length' => $titleLength,
                    'meta_description_length' => $metaDescLength,
                    'h1_count' => $h1Count,
                    'internal_links' => $internalLinks,
                    'external_links' => $externalLinks,
                    'images_without_alt' => $imagesWithoutAlt,
                    'page_load_time' => round($loadTime, 2),
                    'mobile_friendly' => true,
                    'ssl_enabled' => str_starts_with($url, 'https'),
                    'score' => $score,
                    'checked_at' => now()
                ]
            );

            $this->info("Audited: {$url} (Score: {$score}/100)");

        } catch (\Exception $e) {
            $this->error("Error auditing {$url}: " . $e->getMessage());
        }
    }

    private function getTitleLength($html)
    {
        preg_match('/<title[^>]*>(.*?)<\/title>/i', $html, $matches);
        return isset($matches[1]) ? strlen(strip_tags($matches[1])) : 0;
    }

    private function getMetaDescriptionLength($html)
    {
        preg_match('/<meta[^>]*name=["\']description["\'][^>]*content=["\']([^"\']*)["\'][^>]*>/i', $html, $matches);
        return isset($matches[1]) ? strlen($matches[1]) : 0;
    }

    private function countInternalLinks($html)
    {
        return substr_count($html, 'href="/') + substr_count($html, 'href="https://techstop.pro');
    }

    private function countExternalLinks($html)
    {
        preg_match_all('/href=["\']https?:\/\/(?!techstop\.pro)[^"\']*["\']/', $html, $matches);
        return count($matches[0]);
    }

    private function countImagesWithoutAlt($html)
    {
        preg_match_all('/<img[^>]*(?!alt=)[^>]*>/i', $html, $matches);
        return count($matches[0]);
    }

    private function calculateSeoScore($titleLength, $metaDescLength, $h1Count, $imagesWithoutAlt)
    {
        $score = 100;
        
        if ($titleLength < 30 || $titleLength > 60) $score -= 15;
        if ($metaDescLength < 120 || $metaDescLength > 160) $score -= 15;
        if ($h1Count !== 1) $score -= 10;
        if ($imagesWithoutAlt > 0) $score -= ($imagesWithoutAlt * 5);
        
        return max(0, $score);
    }
}