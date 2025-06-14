<?php
namespace App\BLOT\Modules\Analytics;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class AIBugPredictor
{
    public string $name = 'AIBugPredictor';
    public string $description = 'Predicts and flags likely code bugs based on AI heuristics and Laravel logs.';

    public function handle(): void
    {
        Log::info("[BLOT] Running AIBugPredictor module...");

        try {
            $logPath = storage_path('logs/laravel.log');

            if (!File::exists($logPath)) {
                Log::warning("[BLOT] No log file found for AIBugPredictor.");
                return;
            }

            $logContent = File::get($logPath);
            $lines = explode("\n", $logContent);
            $errorSnippets = array_slice(array_filter($lines, function ($line) {
                return Str::contains($line, ['Error', 'Exception', 'Undefined', 'Fatal']);
            }), -25);

            $prediction = $this->analyzeErrors($errorSnippets);

            if (!empty($prediction)) {
                Log::channel('slack')->warning("[BLOT][AI Bug Predictor] Potential bug(s) detected:", $prediction);
            } else {
                Log::info("[BLOT] AIBugPredictor found no critical bug patterns.");
            }

        } catch (\Exception $e) {
            Log::error("[BLOT] AIBugPredictor failed: " . $e->getMessage());
        }
    }

    private function analyzeErrors(array $errors): array
    {
        $alerts = [];

        foreach ($errors as $line) {
            if (Str::contains($line, 'Undefined variable')) {
                $alerts[] = ['type' => 'logic', 'message' => 'Undefined variable usage'];
            } elseif (Str::contains($line, 'Trying to access array offset')) {
                $alerts[] = ['type' => 'logic', 'message' => 'Array offset on null'];
            } elseif (Str::contains($line, 'Call to a member function on null')) {
                $alerts[] = ['type' => 'runtime', 'message' => 'Function call on null object'];
            } elseif (Str::contains($line, 'SQLSTATE[')) {
                $alerts[] = ['type' => 'db', 'message' => 'Potential DB connectivity or syntax issue'];
            }
        }

        return $alerts;
    }
}
