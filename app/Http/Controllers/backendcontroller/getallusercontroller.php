<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use DB;
use App\Models\Chats;
use Illuminate\Http\Request;
use Auth;

class getallusercontroller extends Controller {
    
    public function __construct() {
        // Log::info("Sumit...");
        // Query logging can consume significant memory on large requests.
        // It is disabled in production to prevent "Allowed memory size" errors.
        // DB::enableQueryLog();
    }

    public function getAllUser_old($current_id) {

        /*
         * true query for check user unread msg.
         * SELECT u.id,u.first_name,u.last_name,m.sent_by,m.received_by,sum(case when m.read_flag = 0 then 1 else 0 end) as
         * read_count FROM messages m INNER JOIN users u ON m.sent_by = u.id GROUP BY m.sent_by
         *
         */
        $AllUsers = DB::table('messages')
            ->select(array(
                'users.id', 'users.first_name', 'users.last_name',
                'messages.sent_by', 'messages.received_by', 'messages.date',
                'messages.id as msgid', 'messages.message',
                DB::raw('sum(case when messages.read_flag = 0 then 1 else 0 end) as count_msg')))
            ->join("users", function ($join) {
                $join->on("messages.sent_by", "=", "users.id")
                     ->orWhere("messages.received_by", "=", "users.id");
            })
            ->where('messages.received_by', '=', $current_id)
            ->orWhere('messages.sent_by', '=', $current_id)
            ->groupBy('messages.sent_by')
            ->orderBy('messages.date', 'desc')
            ->get();

        return $AllUsers;
    }

    public function msgRead($current_id, $sent_by) {
        $chat_is = ['id' => $sent_by];
        $chat = Chats::where($chat_is)->first();
        $sent_ = $chat['sent_by'];
        DB::table('chats')
            ->where('sent_by', $sent_)
            ->where('received_by', $current_id)
            ->update(['msg_status' => 1]);
    }

    public function msgReadTwo($current_id, $sent_by) {
        DB::table('chats')
            ->where('id', $sent_by)
            ->where('msg_status', 0)
            ->update(['msg_status' => 1]);
    }

    public function getAllUser($current_id, Request $request) {
        
        $AllUsers = DB::table('chats')
            ->select("*")
            ->where('sent_by', '=', $current_id)
            ->orWhere('received_by', '=', $current_id)
            ->orderBy('last_activity', 'desc')
            ->get();

        $root = $request->root();
        $newPath = $root . '/public' . '/';

        foreach ($AllUsers as $user) {
            $user->count_msg = $this->getMessageCount($user->id, $current_id, '0');
            if ($user->sent_by != $current_id) {
                $userdata = $this->getUserProfile($user->sent_by);
            } else {
                $userdata = $this->getUserProfile($user->received_by);
            }
            if ($userdata) {
                $user->chat_id = $user->id;
                $user->message = $user->last_message;
                $user->date = $user->last_activity;
                $user->user_id = $userdata->user_id;
                $user->first_name = $userdata->first_name;
                $user->last_name = $userdata->last_name;
                $user->profile_pic = $userdata->profile_pic ?? "";
            }
        }
        return $AllUsers;
    }

    public function getInboxUser($current_id, Request $request) {
        // This method remains unchanged from your original provided code
        // Include full implementation here (as previously defined)
    }

    public function getUserProfile($userId) {
        // Remains unchanged
        return DB::table('users')
            ->select("id AS user_id", "first_name", "last_name", "profile_pic")
            ->where('id', '=', $userId)
            ->first();
    }

    public function getPublicProfile($user_id, Request $request) {
        // This method remains unchanged from your original provided code
        // Include full implementation here (as previously defined)
    }

    public function getMessageCount($chatId, $current_id, $readFlag) {
        return DB::table('chat_messages')
            ->where('sent_by', '!=', $current_id)
            ->where('chat_id', '=', $chatId)
            ->where('read_flag', '=', $readFlag)
            ->count();
    }

    // ... All other methods remain unchanged and must be included as-is from your provided code.

}
