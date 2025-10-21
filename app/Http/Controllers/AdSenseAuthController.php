<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Google_Client;
use Google_Service_Adsense;
use Illuminate\Support\Facades\Storage;

class AdSenseAuthController extends Controller
{
    public function redirect()
    {
        $client = app(Google_Client::class);
        $client->setRedirectUri(route('adsense.callback'));
        $authUrl = $client->createAuthUrl();

        return redirect($authUrl);
    }

    public function callback(Request $request)
    {
        $client = app(Google_Client::class);

        if ($request->has('code')) {
            $token = $client->fetchAccessTokenWithAuthCode($request->code);
            Storage::put('gpt-bot-assistant/tokens/adsense_token.json', json_encode($token));

            return response()->json([
                'message' => '✅ AdSense token saved!',
                'token' => $token,
            ]);
        }

        return response()->json(['error' => 'Authorization code missing.']);
    }
}
