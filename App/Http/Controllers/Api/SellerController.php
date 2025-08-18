<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Symfony\Component\HttpFoundation\Response;

class SellerController extends Controller
{
    public function bulkDeleteProducts(...$args): Response
    {
        return response()->json(['stub' => 'App\Http\Controllers\Api\SellerController@bulkDeleteProducts'], 501);
    }
}
