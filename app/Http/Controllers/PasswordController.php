<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PasswordController extends Controller
{
    public function __call($name, $arguments)
    {
        return response("Placeholder controller: PasswordController@{$name}", 200);
    }

    public function forgotPassword(Request $request)
    {
        return response('Placeholder route: PasswordController@forgotPassword', 200);
    }

    public function setNewUserPasswordRq(Request $request)
    {
        return response('Placeholder route: PasswordController@setNewUserPasswordRq', 200);
    }

    public function validateURL(Request $request)
    {
        return response('Placeholder route: PasswordController@validateURL', 200);
    }

}
