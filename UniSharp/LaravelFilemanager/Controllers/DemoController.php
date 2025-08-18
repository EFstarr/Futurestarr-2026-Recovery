<?php
namespace UniSharp\LaravelFilemanager\Controllers;

use App\Http\Controllers\Controller;
use Symfony\Component\HttpFoundation\Response;

class DemoController extends Controller
{
    public function index(...$args): Response
    {
        return response()->json(['stub' => 'UniSharp\LaravelFilemanager\Controllers\DemoController@index'], 501);
    }
}
