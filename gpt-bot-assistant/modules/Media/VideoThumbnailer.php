<?php

namespace App\BLOT\Modules\Media;

use Illuminate\Support\Facades\Log;
use FFMpeg\FFMpeg;
use FFMpeg\Coordinate\TimeCode;

class VideoThumbnailer
{
    public string $name = 'VideoThumbnailer';
    public string $description = 'Auto-generates thumbnails for all uploaded or missing video previews.';

    public function handle(): void
    {
        Log::info('[BLOT] VideoThumbnailer module started.');

        $videoPath = public_path('videos');
        $thumbnailPath = public_path('thumbnails');

        if (!file_exists($videoPath)) {
            Log::warning("[BLOT] Video directory does not exist: {$videoPath}");
            return;
        }

        $ffmpeg = FFMpeg::create();

        foreach (glob($videoPath . '/*.mp4') as $videoFile) {
            $filename = basename($videoFile, '.mp4');
            $thumbnailFile = "$thumbnailPath/{$filename}.jpg";

            if (file_exists($thumbnailFile)) {
                Log::info("[BLOT] Thumbnail already exists: {$thumbnailFile}");
                continue;
            }

            try {
                $video = $ffmpeg->open($videoFile);
                $video->frame(TimeCode::fromSeconds(3))->save($thumbnailFile);
                Log::info("[BLOT] Generated thumbnail for {$videoFile}");
            } catch (\Exception $e) {
                Log::error("[BLOT] Thumbnail generation failed for {$videoFile}: " . $e->getMessage());
            }
        }

        Log::info('[BLOT] VideoThumbnailer module completed.');
    }
}
