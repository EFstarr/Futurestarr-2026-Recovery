<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Symfony\Component\HttpFoundation\Response;

class TalentCategoryController extends Controller
{
    public function categoryById(...$args): Response
    {
        return response()->json(['stub' => 'App\Http\Controllers\Api\TalentCategoryController@categoryById'], 501);
    }
}
