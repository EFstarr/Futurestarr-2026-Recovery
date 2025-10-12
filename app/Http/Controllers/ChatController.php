<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    /**
     * Search for chat users.
     */
    public function searchUsers(Request $request)
    {
        $user = Auth::user();
        $searchTerm = $request->input('search', '');

        // Use Eloquent relationships for cleaner and more maintainable queries
        $followingQuery = $user->following()
            ->where('is_fav', '!=', '1')
            ->where('username', 'LIKE', "%{$searchTerm}%");

        $favQuery = $user->following()
            ->where('is_fav', '1')
            ->where('username', 'LIKE', "%{$searchTerm}%");

        $users = $followingQuery->get();
        $fav_users = $favQuery->get();

        $html = view('ajax-chat-users-list', compact('users', 'fav_users', 'searchTerm'))->render();

        return response()->json(['state' => 1, 'messages' => [$html]]);
    }
}