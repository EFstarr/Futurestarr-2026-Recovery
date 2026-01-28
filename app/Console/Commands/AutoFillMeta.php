<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AutoFillMeta extends Command
{
    protected $signature = 'meta:autofill';
    protected $description = 'Auto-fill meta_tags, meta_description, and alt fields for blog_contents';

    public function handle()
    {
        $updated = 0;

        $posts = DB::table('blog_contents')->get();

        foreach ($posts as $post) {
            $meta_tags = $post->meta_tags;
            $meta_description = $post->meta_description;
            $alt = $post->alt;

            $updates = [];

            if (empty($meta_tags)) {
                $updates['meta_tags'] = Str::limit(strip_tags($post->title), 70);
            }

            if (empty($meta_description)) {
                $updates['meta_description'] = Str::limit(strip_tags($post->content), 155);
            }

            if (empty($alt)) {
                $updates['alt'] = !empty($meta_tags)
                    ? Str::limit(strip_tags($meta_tags), 80)
                    : Str::limit(strip_tags($post->title), 80);
            }

            if (!empty($updates)) {
                DB::table('blog_contents')->where('id', $post->id)->update($updates);
                $updated++;
            }
        }

        $this->info("✅ Autofill complete. Updated $updated blog posts with meta tags, descriptions, and alt.");
    }
}
