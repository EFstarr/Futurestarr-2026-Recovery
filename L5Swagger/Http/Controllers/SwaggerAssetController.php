<?php
namespace L5Swagger\Http\Controllers;

use App\Http\Controllers\Controller;
use Symfony\Component\HttpFoundation\Response;

class SwaggerAssetController extends Controller
{
    public function index(...$args): Response
    {
        return response()->json(['stub' => 'L5Swagger\Http\Controllers\SwaggerAssetController@index'], 501);
    }
}
