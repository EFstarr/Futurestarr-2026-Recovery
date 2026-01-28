<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;
use Spatie\Sitemap\Tags\Video;
use Carbon\Carbon;
use Illuminate\Support\Str;

class GenerateNewsSitemap extends Command
{
    protected $signature = 'sitemap:news';
    protected $description = 'Generate sitemap-news.xml for news blogs (cat_id = 18) in the last 7 days';

    public function handle()
    {
        $sitemap = Sitemap::create();

        $recentNewsPosts = DB::table('blog_contents')
            ->where('cat_id', 18)
            ->where('date', '>=', Carbon::now()->subDays(7)->format('Y-m-d'))
            ->orderBy('date', 'desc')
            ->get();

        foreach ($recentNewsPosts as $post) {
            $url = Url::create("/blog/{$post->slug}")
                ->setLastModificationDate(Carbon::parse($post->updated_at ?? $post->created_at))
                ->setPriority(0.9)
                ->setChangeFrequency(Url::CHANGE_FREQUENCY_DAILY);

            if (!empty($post->blog_video)) {
                $url->addVideo(
                    Video::create()
                        ->setTitle($post->meta_tags ?: 'Future Starr News Video')
                        ->setDescription(Str::limit(strip_tags($post->content), 150))
                        ->setThumbnail("https://futurestarr.com/assets/images/futurestarr_logo.jpg")
                        ->setContentLoc(asset($post->blog_video))
                );
            }

            $sitemap->add($url);
        }

        $sitemap->writeToFile(public_path('sitemap-news.xml'));

        $this->info("✅ sitemap-news.xml generated for News category (cat_id = 18) with " . count($recentNewsPosts) . " posts.");
    }
}
