<?php

namespace App\Services;

use Google\Client;
use Google\Service\Adsense;

class AdSenseService
{
    public function getClient()
    {
        $client = new Client();
        $client->setAuthConfig(storage_path('app/oauth/adsense_credentials.json'));
        $client->addScope(Adsense::ADSENSE_READONLY);
        $client->setRedirectUri(config('app.url') . '/oauth/google/callback');
        $client->setAccessType('offline');
        $client->setPrompt('consent');

        return $client;
    }

    public function getAdSenseData($accessToken)
    {
        $client = $this->getClient();
        $client->setAccessToken($accessToken);

        $service = new Adsense($client);
        $account = $service->accounts->listAccounts()->getAccounts()[0]->getName();

        $report = $service->accounts_reports->generate($account, [
            'dateRange' => 'TODAY',
            'metrics' => ['ESTIMATED_EARNINGS', 'CLICKS', 'PAGE_VIEWS', 'COST_PER_CLICK'],
        ]);

        return $report->getRows()[0];
    }
}
