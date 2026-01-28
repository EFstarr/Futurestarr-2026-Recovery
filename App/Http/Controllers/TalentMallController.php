<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Symfony\Component\HttpFoundation\Response;

class TalentMallController extends Controller
{
    public function show(...$args): Response
    {
        return response()->json(['stub' => 'App\Http\Controllers\TalentMallController@show'], 501);
    }
}
