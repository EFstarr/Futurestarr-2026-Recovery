<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Symfony\Component\HttpFoundation\Response;

class AboutusController extends Controller
{
    public function indexInertia(...$args): Response
    {
        return response()->json(['stub' => 'App\Http\Controllers\AboutusController@indexInertia'], 501);
    }
}
