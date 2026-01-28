<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Symfony\Component\HttpFoundation\Response;

class TalentMallController extends Controller
{
    public function index(...$args): Response
    {
        return response()->json(['stub' => 'App\Http\Controllers\Api\TalentMallController@index'], 501);
    }
}
