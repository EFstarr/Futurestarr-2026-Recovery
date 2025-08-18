<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Symfony\Component\HttpFoundation\Response;

class BlogCommentController extends Controller
{
    public function update(...$args): Response
    {
        return response()->json(['stub' => 'App\Http\Controllers\Admin\BlogCommentController@update'], 501);
    }
}
