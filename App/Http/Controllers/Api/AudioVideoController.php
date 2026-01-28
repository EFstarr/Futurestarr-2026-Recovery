<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Symfony\Component\HttpFoundation\Response;

class AudioVideoController extends Controller
{
    public function videoCallinggetdata(...$args): Response
    {
        return response()->json(['stub' => 'App\Http\Controllers\Api\AudioVideoController@videoCallinggetdata'], 501);
    }
}
