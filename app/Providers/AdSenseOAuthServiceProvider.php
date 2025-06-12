<?php

namespace App\Providers;

use Google_Client;
use Illuminate\Support\ServiceProvider;

class AdSenseOAuthServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->app->singleton(Google_Client::class, function () {
            $client = new Google_Client();
            $client->setAuthConfig(storage_path('app/oauth/adsense_credentials.json'));
            $client->addScope('https://www.googleapis.com/auth/adsense.readonly');
            $client->setAccessType('offline');
            $client->setPrompt('consent');
            $client->setRedirectUri(route('adsense.auth.callback'));

            if (session()->has('adsense_token')) {
                $client->setAccessToken(session('adsense_token'));

                // Refresh token if expired
                if ($client->isAccessTokenExpired()) {
                    $refreshToken = $client->getRefreshToken();
                    if ($refreshToken) {
                        $client->fetchAccessTokenWithRefreshToken($refreshToken);
                        session(['adsense_token' => $client->getAccessToken()]);
                    }
                }
            }

            return $client;
        });
    }

    public function boot() {}
}
