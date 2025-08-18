<?php
namespace L5Swagger\Http\Controllers;

use App\Http\Controllers\Controller;
use Symfony\Component\HttpFoundation\Response;

class SwaggerController extends Controller
{
    public function api(...$args): Response
    {
        return response()->json(['stub' => 'L5Swagger\Http\Controllers\SwaggerController@api'], 501);
    }
}
