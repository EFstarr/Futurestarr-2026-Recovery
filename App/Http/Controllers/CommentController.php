<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Symfony\Component\HttpFoundation\Response;

class CommentController extends Controller
{
    public function index(...$args): Response
    {
        return response()->json(['stub' => 'App\Http\Controllers\CommentController@index'], 501);
    }
}
