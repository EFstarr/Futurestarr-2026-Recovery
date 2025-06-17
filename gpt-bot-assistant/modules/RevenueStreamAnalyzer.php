<?php

namespace App\Console\Modules;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class RevenueStreamAnalyzer
{
    private string $base = 'https://adsense.googleapis.com/v2/accounts/';
    private ?string $account;
    private ?string $token;

    public function __construct()
    {
        $this->account = env('ADSENSE_ACCOUNT_ID');     // e.g. "pub-1234567890"
        $this->token   = env('ADSENSE_API_TOKEN');      // OAuth 2.0 bearer
    }

    public function __invoke(): void
    {
        if (!$this->account || !$this->token) {
            Log::warning('[Revenue] credentials missing – job skipped');
            return;
        }

        $url  = "{$this->base}{$this->account}/reports:generate";
        $day  = now();
        $resp = Http::timeout(10)
                    ->withToken($this->token)
                    ->acceptJson()
                    ->post($url, [
                        'dateRange' => [
                            'startDate' => $day->only(['year','month','day']),
                            'endDate'   => $day->only(['year','month','day']),
                        ],
                        'metrics'   => ['ESTIMATED_EARNINGS'],
                    ]);

        if ($resp->failed()) {
            Log::error('[Revenue] '.($resp->json('error.message') ?? 'unknown error'),
                       ['status' => $resp->status()]);
            return;
        }

        $earn = (float) data_get($resp->json(),
                                 'totals.0.metricValues.0.doubleValue', 0);

        Storage::append('logs/adsense_revenue.log',
            now()->toIso8601String()." → $".$earn);

        if ($earn < 150) {
            Log::warning("[Revenue] low earnings: \${$earn}");
            // MonetizationModule::triggerEmergencyScan();
        }

        Log::info("[Revenue] earnings OK: \${$earn}");
    }
}
