<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Symfony\Component\HttpFoundation\Response;

class PublicProfileController extends Controller
{
    public function sellerPublicProfile(...$args): Response
    {
        return response()->json(['stub' => 'App\Http\Controllers\Api\PublicProfileController@sellerPublicProfile'], 501);
    }
}
