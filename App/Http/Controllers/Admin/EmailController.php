<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Symfony\Component\HttpFoundation\Response;

class EmailController extends Controller
{
    public function create(...$args): Response
    {
        return response()->json(['stub' => 'App\Http\Controllers\Admin\EmailController@create'], 501);
    }
}
