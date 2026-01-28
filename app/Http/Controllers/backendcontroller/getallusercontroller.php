<?php

namespace App\Http\Controllers;

use App\Models\Chats;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class getallusercontroller extends Controller
{
    public function __construct()
    {
        // Never enable query logging in production; it can explode memory on large requests.
        // DB::enableQueryLog();
    }

    public function getAllUser_old($current_id)
    {
        return DB::table('messages')
            ->select([
                'users.id',
                'users.first_name',
                'users.last_name',
                'messages.sent_by',
                'messages.received_by',
                'messages.date',
                'messages.id as msgid',
                'messages.message',
                DB::raw('sum(case when messages.read_flag = 0 then 1 else 0 end) as count_msg'),
            ])
            ->join('users', function ($join) {
                $join->on('messages.sent_by', '=', 'users.id')
                     ->orWhere('messages.received_by', '=', 'users.id');
            })
            ->where(function ($q) use ($current_id) {
                $q->where('messages.received_by', '=', $current_id)
                  ->orWhere('messages.sent_by', '=', $current_id);
            })
            ->groupBy('messages.sent_by')
            ->orderBy('messages.date', 'desc')
            ->get();
    }

    public function msgRead($current_id, $sent_by)
    {
        $chat = Chats::where(['id' => $sent_by])->first();
        if (!$chat) return;

        DB::table('chats')
            ->where('sent_by', $chat->sent_by)
            ->where('received_by', $current_id)
            ->update(['msg_status' => 1]);
    }

    public function msgReadTwo($current_id, $sent_by)
    {
        DB::table('chats')
            ->where('id', $sent_by)
            ->where('msg_status', 0)
            ->update(['msg_status' => 1]);
    }

    public function getAllUser($current_id, Request $request)
    {
        $rows = DB::table('chats')
            ->where(function ($q) use ($current_id) {
                $q->where('sent_by', '=', $current_id)
                  ->orWhere('received_by', '=', $current_id);
            })
            ->orderBy('last_activity', 'desc')
            ->get();

        foreach ($rows as $row) {
            $row->count_msg = $this->getMessageCount($row->id, $current_id, 0);

            $otherUserId = ($row->sent_by != $current_id) ? $row->sent_by : $row->received_by;
            $u = $this->getUserProfile($otherUserId);

            if ($u) {
                $row->chat_id = $row->id;
                $row->message = $row->last_message;
                $row->date = $row->last_activity;
                $row->user_id = $u->user_id;
                $row->first_name = $u->first_name;
                $row->last_name = $u->last_name;
                $row->profile_pic = $u->profile_pic ?? '';
            }
        }

        return $rows;
    }

    public function getInboxUser($current_id, Request $request)
    {
        // Preserve behavior but keep it safe/clean.
        $data = [];

        $data['Users'] = DB::table('chats AS ch')
            ->where('ch.received_by', '=', $current_id)
            ->where('ch.last_message_sender', '=', $current_id)
            ->whereIn('ch.last_activity', function ($query) use ($current_id) {
                $query->select(DB::raw('max(last_activity)'))
                    ->from('chats AS c')
                    ->whereColumn('c.sent_by', 'ch.sent_by')
                    ->where('c.received_by', '=', $current_id);
            })
            ->get();

        $data['unread_msg_count'] = DB::table('chats')
            ->select(DB::raw('COUNT(*) as c, sent_by'))
            ->where('msg_status', '=', 0)
            ->where('received_by', '=', $current_id)
            ->groupBy('sent_by')
            ->get();

        foreach ($data['Users'] as $row) {
            $row->count_msg = $this->getMessageCount($row->id, $current_id, 0);

            $otherUserId = ($row->sent_by != $current_id) ? $row->sent_by : $row->received_by;
            $u = $this->getUserProfile($otherUserId);

            if ($u) {
                $row->chat_id = $row->id;
                $row->message = $row->last_message;
                $row->date = $row->last_activity;
                $row->user_id = $u->user_id;
                $row->first_name = $u->first_name;
                $row->last_name = $u->last_name;
                $row->profile_pic = $u->profile_pic ?? '';
            }
        }

        return $data;
    }

    public function getUserProfile($userId)
    {
        return DB::table('users')
            ->select('id AS user_id', 'first_name', 'last_name', 'profile_pic')
            ->where('id', '=', $userId)
            ->first();
    }

    public function getMessageCount($chatId, $current_id, $readFlag)
    {
        return DB::table('chat_messages')
            ->where('sent_by', '!=', $current_id)
            ->where('chat_id', '=', $chatId)
            ->where('read_flag', '=', $readFlag)
            ->count();
    }

    public function getUserSetting($user_id)
    {
        return DB::table('users')->where('id', '=', $user_id)->first();
    }

    public function autoreplySetting(Request $request)
    {
        $input = $request->all();
        $userId = Auth::user()->id;

        DB::table('users')
            ->where('id', '=', $userId)
            ->update([
                'auto_reply' => $input['auto_reply'] ?? 0,
                'automatic_message' => $input['message'] ?? '',
            ]);

        return response()->json(['success' => true, 'message' => 'Setting Saved']);
    }
}
