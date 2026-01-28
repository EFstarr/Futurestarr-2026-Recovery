<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Symfony\Component\HttpFoundation\Response;

class BuyerController extends Controller
{
    public function addCommentToTalent(...$args): Response
    {
        return response()->json(['stub' => 'App\Http\Controllers\Api\BuyerController@addCommentToTalent'], 501);
    }
}
