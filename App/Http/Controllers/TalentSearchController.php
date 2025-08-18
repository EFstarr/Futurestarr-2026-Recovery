<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Symfony\Component\HttpFoundation\Response;

class TalentSearchController extends Controller
{
    public function index(...$args): Response
    {
        return response()->json(['stub' => 'App\Http\Controllers\TalentSearchController@index'], 501);
    }
}
