<?php

namespace App\Console\Modules;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class RevenueStreamAnalyzer
{
    protected $adsenseApiUrl = 'https://adsense.googleapis.com/v2/accounts/';
    protected $accountId; // Example: pub-xxxxxxxxxxxxxxx

    public function __construct()
    {
        $this->accountId = env('ADSENSE_ACCOUNT_ID');
    }

    public function run()
    {
        Log::info('[RevenueStreamAnalyzer] Checking Google AdSense revenue...');

        if (!$this->accountId || !env('ADSENSE_API_TOKEN')) {
            Log::warning('[RevenueStreamAnalyzer] AdSense credentials missing.');
            return;
        }

        $today = now()->toDateString();
        $url = $this->adsenseApiUrl . $this->accountId . "/reports:generate";
        
        $response = Http::withToken(env('ADSENSE_API_TOKEN'))->post($url, [
            'dateRange' => [
                'startDate' => ['year' => now()->year, 'month' => now()->month, 'day' => now()->day],
                'endDate'   => ['year' => now()->year, 'month' => now()->month, 'day' => now()->day],
            ],
            'metrics' => ['ESTIMATED_EARNINGS']
        ]);

        if ($response->failed()) {
            Log::error('[RevenueStreamAnalyzer] Failed to retrieve AdSense revenue.');
            return;
        }

        $earnings = floatval($response->json('totals.0.metricValues.0.doubleValue') ?? 0);
        Storage::append('gpt-bot-assistant/logs/adsense_revenue.log', now() . " → Revenue: $" . $earnings);

        if ($earnings < 150) {
            Log::warning("[RevenueStreamAnalyzer] 🚨 LOW EARNINGS: \${$earnings}. Triggering emergency monetization scan...");
            // Hook: MonetizationModule::triggerEmergencyScan();
        }

        Log::info("[RevenueStreamAnalyzer] ✅ Earnings fetched: \${$earnings}");
    }
}
