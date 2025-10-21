<?php
namespace App\BLOT\Modules\Ads;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Http;

class AdsTxtAutoUpdater
{
    public string $name = 'AdsTxtAutoUpdater';
    public string $description = 'Keeps ads.txt up to date with verified ad networks.';

    public function handle(): void
    {
        Log::info("[BLOT] Starting AdsTxtAutoUpdater...");

        $sourceUrl = config('blot.ads_txt_source', 'https://futurestarr.com/ads-partners.txt');
        $destination = public_path('ads.txt');

        try {
            $response = Http::get($sourceUrl);
            if ($response->successful()) {
                file_put_contents($destination, $response->body());
                Log::info("[BLOT] ads.txt successfully updated from source: $sourceUrl");
            } else {
                Log::warning("[BLOT] Failed to fetch ads.txt from $sourceUrl (Status: {$response->status()})");
            }
        } catch (\Exception $e) {
            Log::error("[BLOT] Exception during ads.txt update: " . $e->getMessage());
        }
    }
}
