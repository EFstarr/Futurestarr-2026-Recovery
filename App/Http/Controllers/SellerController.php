<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Symfony\Component\HttpFoundation\Response;

class SellerController extends Controller
{
    public function imageUpload(...$args): Response
    {
        return response()->json(['stub' => 'App\Http\Controllers\SellerController@imageUpload'], 501);
    }
}
