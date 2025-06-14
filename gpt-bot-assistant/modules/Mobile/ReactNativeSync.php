<?php
namespace App\BLOT\Modules\Mobile;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Artisan;

class ReactNativeSync
{
    public string $name = 'ReactNativeSync';
    public string $description = 'Synchronizes Laravel API changes with React Native mobile app components.';

    public function handle(): void
    {
        Log::info("[BLOT] Starting ReactNativeSync module...");

        try {
            // Step 1: Detect recent API route changes (e.g., routes/api.php)
            $changedRoutes = $this->detectApiChanges();

            // Step 2: Trigger mobile CI or notify mobile devs via webhook (optional)
            if (!empty($changedRoutes)) {
                Http::post(config('blot.react_native_sync_webhook'), [
                    'changed_routes' => $changedRoutes,
                    'triggered_by' => 'BLOT',
                    'env' => app()->environment(),
                ]);

                Log::info("[BLOT] ReactNativeSync webhook posted with updated API changes.");
            } else {
                Log::info("[BLOT] No recent API changes detected for mobile sync.");
            }

            // Step 3: Clear & re-cache config and routes for mobile response
            Artisan::call('config:cache');
            Artisan::call('route:cache');

            Log::info("[BLOT] ReactNativeSync module completed successfully.");
        } catch (\Exception $e) {
            Log::error("[BLOT] ReactNativeSync failed: " . $e->getMessage());
        }
    }

    private function detectApiChanges(): array
    {
        // Stubbed version: In a real scenario, integrate with Git diff logic or DB versioning
        $recentlyChanged = now()->subMinutes(30);
        $files = [
            base_path('routes/api.php'),
            app_path('Http/Controllers/Api/'),
        ];

        $changed = [];
        foreach ($files as $fileOrDir) {
            if (is_file($fileOrDir) && filemtime($fileOrDir) >= $recentlyChanged->timestamp) {
                $changed[] = $fileOrDir;
            } elseif (is_dir($fileOrDir)) {
                foreach (scandir($fileOrDir) as $file) {
                    $path = $fileOrDir . '/' . $file;
                    if (is_file($path) && filemtime($path) >= $recentlyChanged->timestamp) {
                        $changed[] = $path;
                    }
                }
            }
        }

        return $changed;
    }
}
