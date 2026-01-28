<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function __call($name, $arguments)
    {
        return response("Placeholder controller: UserController@{$name}", 200);
    }

    public function authenticate(Request $request)
    {
        return response('Placeholder route: UserController@authenticate', 200);
    }

    public function buyerAccount(Request $request)
    {
        return response('Placeholder route: UserController@buyerAccount', 200);
    }

    public function changeUserAccountPassword(Request $request)
    {
        return response('Placeholder route: UserController@changeUserAccountPassword', 200);
    }

    public function deleteUserAccount(Request $request)
    {
        return response('Placeholder route: UserController@deleteUserAccount', 200);
    }

    public function editCoverPic(Request $request)
    {
        return response('Placeholder route: UserController@editCoverPic', 200);
    }

    public function fetchUserInfo(Request $request)
    {
        return response('Placeholder route: UserController@fetchUserInfo', 200);
    }

    public function getAwards(Request $request)
    {
        return response('Placeholder route: UserController@getAwards', 200);
    }

    public function getFollowing(Request $request)
    {
        return response('Placeholder route: UserController@getFollowing', 200);
    }

    public function getRiders(Request $request)
    {
        return response('Placeholder route: UserController@getRiders', 200);
    }

    public function handleAppleCallback(Request $request)
    {
        return response('Placeholder route: UserController@handleAppleCallback', 200);
    }

    public function logout(Request $request)
    {
        return response('Placeholder route: UserController@logout', 200);
    }

    public function managePublicProfile(Request $request)
    {
        return response('Placeholder route: UserController@managePublicProfile', 200);
    }

    public function publicProfileStore(Request $request)
    {
        return response('Placeholder route: UserController@publicProfileStore', 200);
    }

    public function publicProfileStoreBio(Request $request)
    {
        return response('Placeholder route: UserController@publicProfileStoreBio', 200);
    }

    public function publicProfileStoreImage(Request $request)
    {
        return response('Placeholder route: UserController@publicProfileStoreImage', 200);
    }

    public function redirectToApple(Request $request)
    {
        return response('Placeholder route: UserController@redirectToApple', 200);
    }

    public function register(Request $request)
    {
        return response('Placeholder route: UserController@register', 200);
    }

    public function sellerAccount(Request $request)
    {
        return response('Placeholder route: UserController@sellerAccount', 200);
    }

    public function socialUserRegister(Request $request)
    {
        return response('Placeholder route: UserController@socialUserRegister', 200);
    }

    public function unfollowUser(Request $request)
    {
        return response('Placeholder route: UserController@unfollowUser', 200);
    }

    public function updateProfilePicture(Request $request)
    {
        return response('Placeholder route: UserController@updateProfilePicture', 200);
    }

    public function updateRole(Request $request)
    {
        return response('Placeholder route: UserController@updateRole', 200);
    }

    public function userAccountUpdate(Request $request)
    {
        return response('Placeholder route: UserController@userAccountUpdate', 200);
    }

    public function usernotification(Request $request)
    {
        return response('Placeholder route: UserController@usernotification', 200);
    }

    public function verifyUser(Request $request)
    {
        return response('Placeholder route: UserController@verifyUser', 200);
    }

}
