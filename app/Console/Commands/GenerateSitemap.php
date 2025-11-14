<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Post;
use Carbon\Carbon;

class GenerateSitemap extends Command
{
    protected $signature = 'sitemap:generate';
    protected $description = 'Generate XML sitemap automatically';

    public function handle()
    {
        $sitemap = '<?xml version="1.0" encoding="UTF-8"?>' . PHP_EOL;
        $sitemap .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . PHP_EOL;

        // Static pages
        $pages = [
            ['url' => '/', 'priority' => '1.0', 'changefreq' => 'daily'],
            ['url' => '/services', 'priority' => '0.9', 'changefreq' => 'weekly'],
            ['url' => '/about', 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['url' => '/blog', 'priority' => '0.9', 'changefreq' => 'daily'],
            ['url' => '/contact', 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['url' => '/privacy-policy', 'priority' => '0.3', 'changefreq' => 'yearly'],
            ['url' => '/terms-conditions', 'priority' => '0.3', 'changefreq' => 'yearly'],
        ];

        foreach ($pages as $page) {
            $sitemap .= '  <url>' . PHP_EOL;
            $sitemap .= '    <loc>' . config('app.url') . $page['url'] . '</loc>' . PHP_EOL;
            $sitemap .= '    <lastmod>' . Carbon::now()->format('Y-m-d') . '</lastmod>' . PHP_EOL;
            $sitemap .= '    <changefreq>' . $page['changefreq'] . '</changefreq>' . PHP_EOL;
            $sitemap .= '    <priority>' . $page['priority'] . '</priority>' . PHP_EOL;
            $sitemap .= '  </url>' . PHP_EOL;
        }

        // Blog posts
        $posts = Post::published()->get();
        foreach ($posts as $post) {
            $sitemap .= '  <url>' . PHP_EOL;
            $sitemap .= '    <loc>' . config('app.url') . '/blog/' . $post->slug . '</loc>' . PHP_EOL;
            $sitemap .= '    <lastmod>' . $post->updated_at->toISOString() . '</lastmod>' . PHP_EOL;
            $sitemap .= '    <changefreq>weekly</changefreq>' . PHP_EOL;
            $sitemap .= '    <priority>0.8</priority>' . PHP_EOL;
            $sitemap .= '  </url>' . PHP_EOL;
        }

        $sitemap .= '</urlset>';

        file_put_contents(public_path('sitemap.xml'), $sitemap);
        $this->info('Sitemap generated successfully!');
    }
}