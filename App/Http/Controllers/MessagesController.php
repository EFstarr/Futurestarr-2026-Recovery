<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Symfony\Component\HttpFoundation\Response;

class MessagesController extends Controller
{
    public function getOldMessages(...$args): Response
    {
        return response()->json(['stub' => 'App\Http\Controllers\MessagesController@getOldMessages'], 501);
    }
}
