<?php
namespace App\BLOT\Modules\SEO;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class GoogleNewsOptimizer
{
    public string $name = 'GoogleNewsOptimizer';
    public string $description = 'SEO optimizer for Google News indexing, schema updates, and RSS feed pings.';

    public function handle(): void
    {
        Log::info("[BLOT] Running GoogleNewsOptimizer module...");

        try {
            // Step 1: Validate sitemap freshness
            $sitemapPath = public_path('sitemap.xml');
            if (file_exists($sitemapPath)) {
                $modifiedTime = filemtime($sitemapPath);
                $isFresh = now()->diffInMinutes(date('Y-m-d H:i:s', $modifiedTime)) < 60;

                if (!$isFresh) {
                    Artisan::call('sitemap:generate');
                    Log::info("[BLOT] Sitemap regenerated for freshness.");
                } else {
                    Log::info("[BLOT] Sitemap is fresh — no regeneration needed.");
                }
            } else {
                Artisan::call('sitemap:generate');
                Log::info("[BLOT] Sitemap did not exist — generated new.");
            }

            // Step 2: Enhance schema markup for NewsArticle
            $this->injectNewsSchema();

            // Step 3: Ping Google News with sitemap
            Http::get('https://www.google.com/ping', [
                'sitemap' => url('sitemap.xml'),
            ]);
            Log::info("[BLOT] Google News pinged with sitemap.");
        } catch (\Exception $e) {
            Log::error("[BLOT] GoogleNewsOptimizer failed: " . $e->getMessage());
        }
    }

    private function injectNewsSchema(): void
    {
        // You can customize this logic to rewrite Blade views or inject JSON-LD in meta
        $blogFiles = Storage::disk('views')->allFiles('blog');

        foreach ($blogFiles as $file) {
            $content = Storage::disk('views')->get($file);

            if (!Str::contains($content, 'NewsArticle')) {
                $schema = <<<LD
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "NewsArticle",
  "mainEntityOfPage": {
    "@type": "WebPage",
    "@id": "{{ url()->current() }}"
  },
  "headline": "{{ \$blog->title ?? '' }}",
  "image": "{{ asset('blog-media/' . (\$blog->blog_img ?? 'default.jpg')) }}",
  "datePublished": "{{ \$blog->created_at ?? now() }}",
  "author": {
    "@type": "Person",
    "name": "{{ \$blog->author_first_name ?? 'FutureStarr' }}"
  },
  "publisher": {
    "@type": "Organization",
    "name": "FutureStarr",
    "logo": {
      "@type": "ImageObject",
      "url": "{{ asset('images/logo.png') }}"
    }
  }
}
</script>
LD;

                $updated = str_replace('</head>', $schema . PHP_EOL . '</head>', $content);
                Storage::disk('views')->put($file, $updated);
                Log::info("[BLOT] Injected News schema into view: $file");
            }
        }
    }
}
