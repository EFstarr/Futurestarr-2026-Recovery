<?php
namespace UniSharp\LaravelFilemanager\Controllers;

use App\Http\Controllers\Controller;
use Symfony\Component\HttpFoundation\Response;

class LfmController extends Controller
{
    public function show(...$args): Response
    {
        return response()->json(['stub' => 'UniSharp\LaravelFilemanager\Controllers\LfmController@show'], 501);
    }
}
