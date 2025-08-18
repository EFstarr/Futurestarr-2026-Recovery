<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Symfony\Component\HttpFoundation\Response;

class AudioVideoController extends Controller
{
    public function callingCancel(...$args): Response
    {
        return response()->json(['stub' => 'App\Http\Controllers\AudioVideoController@callingCancel'], 501);
    }
}
