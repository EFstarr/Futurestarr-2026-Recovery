<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Symfony\Component\HttpFoundation\Response;

class AdminController extends Controller
{
    public function change_password(...$args): Response
    {
        return response()->json(['stub' => 'App\Http\Controllers\Admin\AdminController@change_password'], 501);
    }
}
