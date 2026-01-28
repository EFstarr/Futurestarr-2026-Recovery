<?php
namespace Laravel\Sanctum\Http\Controllers;

use App\Http\Controllers\Controller;
use Symfony\Component\HttpFoundation\Response;

class CsrfCookieController extends Controller
{
    public function show(...$args): Response
    {
        return response()->json(['stub' => 'Laravel\Sanctum\Http\Controllers\CsrfCookieController@show'], 501);
    }
}
