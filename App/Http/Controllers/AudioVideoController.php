<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Symfony\Component\HttpFoundation\Response;

class AudioVideoController extends Controller
{
    public function receiveAudioCall(...$args): Response
    {
        return response()->json(['stub' => 'App\Http\Controllers\AudioVideoController@receiveAudioCall'], 501);
    }
}
