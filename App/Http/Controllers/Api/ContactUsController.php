<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Symfony\Component\HttpFoundation\Response;

class ContactUsController extends Controller
{
    public function contactUs(...$args): Response
    {
        return response()->json(['stub' => 'App\Http\Controllers\Api\ContactUsController@contactUs'], 501);
    }
}
