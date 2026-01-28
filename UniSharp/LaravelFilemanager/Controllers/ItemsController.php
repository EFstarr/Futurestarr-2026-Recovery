<?php
namespace UniSharp\LaravelFilemanager\Controllers;

use App\Http\Controllers\Controller;
use Symfony\Component\HttpFoundation\Response;

class ItemsController extends Controller
{
    public function doMove(...$args): Response
    {
        return response()->json(['stub' => 'UniSharp\LaravelFilemanager\Controllers\ItemsController@doMove'], 501);
    }
}
