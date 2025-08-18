<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Symfony\Component\HttpFoundation\Response;

class PageController extends Controller
{
    public function destroy(...$args): Response
    {
        return response()->json(['stub' => 'App\Http\Controllers\Admin\PageController@destroy'], 501);
    }
}
