<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;
use Spatie\Sitemap\Tags\Video;
use Carbon\Carbon;
use Illuminate\Support\Str;

class GenerateSitemap extends Command
{
    protected $signature = 'sitemap:generate';
    protected $description = 'Generate sitemap.xml with homepage, static pages, blog categories, all blog posts, and video metadata';

    public function handle()
    {
        $sitemap = Sitemap::create();

        // 1. Static routes
        $sitemap->add(Url::create('/'));
        $sitemap->add(Url::create('/blogs'));
        $sitemap->add(Url::create('/news'));
        $sitemap->add(Url::create('/contact'));
        $sitemap->add(Url::create('/privacy-policy'));

        // 2. Blog categories (static list — you can switch to dynamic if categories are in DB)
        $blogCategories = [
            'author',
            'entertainment',
            'music',
            'photography',
            'comedy',
            'model',
            'fitness',
            'social studies',
            'science',
            'food',
            'nutrition',
            'mathematics',
            'cosmetics',
            'fashion designer',
            'tattoo artist',
            'other',
            'news',
        ];

        foreach ($blogCategories as $category) {
            $sitemap->add(Url::create("/blog/{$category}"));
        }

        // 3. All blog posts from DB (with optional video metadata)
        $posts = DB::table('blog_contents')->orderBy('created_at', 'desc')->get();

        foreach ($posts as $post) {
            $url = Url::create("/blog/{$post->slug}")
                ->setLastModificationDate(Carbon::parse($post->updated_at ?? $post->created_at))
                ->setPriority(0.8)
                ->setChangeFrequency(Url::CHANGE_FREQUENCY_WEEKLY);

            if (!empty($post->blog_video)) {
                $url->addVideo(
                    Video::create()
                        ->setTitle($post->meta_tags ?: 'Future Starr Blog Video')
                        ->setDescription(Str::limit(strip_tags($post->content), 150))
                        ->setThumbnail("https://futurestarr.com/assets/images/futurestarr_logo.jpg")
                        ->setContentLoc(asset($post->blog_video))
                );
            }

            $sitemap->add($url);
        }

        $sitemap->writeToFile(public_path('sitemap.xml'));

        $this->info("✅ sitemap.xml generated with homepage, categories, static pages, " . count($posts) . " blog posts, and video metadata.");
    }
}


