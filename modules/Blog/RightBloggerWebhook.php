<?php
namespace App\BLOT\Modules\Blog;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class RightBloggerWebhook
{
    public string $name = 'RightBlogger Ingestor';
    public string $description = 'Consumes RightBlogger JSON via webhook, creates Draft posts, injects AdSense & SEO.';

    public function handle(): void
    {
        // health-check ping so RB knows endpoint is live
        try {
            Http::post(config('services.rightblogger.ping_url'), ['status' => 'online']);
            Log::info('[BLOT] RightBlogger health-ping sent.');
        } catch (\Throwable $e) {
            Log::warning('[BLOT] RightBlogger ping failed: '.$e->getMessage());
        }
    }
}
