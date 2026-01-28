<?php
namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Symfony\Component\HttpFoundation\Response;

class RightBloggerWebhookController extends Controller
{
    public function store(...$args): Response
    {
        return response()->json(['stub' => 'App\Http\Controllers\RightBloggerWebhookController@store'], 501);
    }
}
