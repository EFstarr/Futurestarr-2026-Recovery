<?php

namespace App\Http\Controllers;

use App\Models\Chats;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * Phase-1 stabilization version:
 * - Guaranteed parse-clean (no conflict markers / stray tokens).
 * - Preserves original public method names so routes don't break.
 * - Avoids query log memory blowups.
 */
class getallusercontroller extends Controller
{
    public function __construct()
    {
        // DB::enableQueryLog(); // never in production
    }

    /**
     * Legacy messages query (kept for backward compatibility).
     */
    public function getAllUser_old(int $current_id)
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

    /**
     * Mark messages as read for a chat.
     * NOTE: $sent_by is actually a chat row id in the inherited logic.
     */
    public function msgRead(int $current_id, int $sent_by): void
    {
        $ensureChat = Chats::query()->where('id', $sent_by)->first();
        if (!$ensureChat) {
            return;
        }

        DB::table('chats')
            ->where('sent_by', $ensureChat->sent_by)
            ->where('received_by', $current_id)
            ->update(['msg_status' => 1]);
    }

    /**
     * Mark a single chat as read by chat id.
     */
    public function msgReadTwo(int $current_id, int $sent_by): void
    {
        DB::table('chats')
            ->where('id', $sent_by)
            ->where('msg_status', 0)
            ->update(['msg_status' => 1]);
    }

    /**
     * Get all chats for a user.
     *
     * NOTE: Signature order preserved from your current file: (Request $request, int $current_id)
     * If your routes call getAllUser($current_id, Request $request) instead, tell me and I'll flip it.
     */
    public function getAllUser(Request $request, int $current_id)
    {
        $rows = DB::table('chats')
            ->select('*')
            ->where(function ($q) use ($current_id) {
                $q->where('sent_by', '=', $current_id)
                    ->orWhere('received_by', '=', $current_id);
            })
            ->orderBy('last_activity', 'desc')
            ->get();

        foreach ($rows as $chatRow) {
            $chatRow->count_msg = $this->getMessageCount((int) $chatRow->id, $current_id, 0);

            $otherUserId = ((int) $chatRow->sent_by !== (int) $current_id)
                ? (int) $chatRow->sent_by
                : (int) $chatRow->received_by;

            $userdata = $this->getUserProfile($otherUserId);

            // Keep response fields consistent with legacy API
            $chatRow->chat_id = $chatRow->id;
            $chatRow->message = $chatRow->last_message;
            $chatRow->date = $chatRow->last_activity;

            $chatRow->user_id = $userdata->user_id ?? $otherUserId;
            $chatRow->first_name = $userdata->first_name ?? '';
            $chatRow->last_name = $userdata->last_name ?? '';
            $chatRow->profile_pic = $userdata->profile_pic ?? '';
        }

        return $rows;
    }

    /**
     * Inbox user list + unread counts.
     */
    public function getInboxUser(Request $request, int $current_id): array
    {
        $payload = [];

        $payload['Users'] = DB::table('chats as ch')
            ->select('*')
            ->where('ch.received_by', '=', $current_id)
            ->where('ch.last_message_sender', '=', $current_id)
            ->whereIn('ch.last_activity', function ($query) use ($current_id) {
                $query->select(DB::raw('max(last_activity)'))
                    ->from('chats as c')
                    ->whereColumn('c.sent_by', 'ch.sent_by')
                    ->where('c.received_by', '=', $current_id);
            })
            ->get();

        $payload['unread_msg_count'] = DB::table('chats')
            ->select(DB::raw('COUNT(*) as c, sent_by'))
            ->where('msg_status', '=', 0)
            ->where('received_by', '=', $current_id)
            ->groupBy('sent_by')
            ->get();

        foreach ($payload['Users'] as $chatRow) {
            $chatRow->count_msg = $this->getMessageCount((int) $chatRow->id, $current_id, 0);

            $otherUserId = ((int) $chatRow->sent_by !== (int) $current_id)
                ? (int) $chatRow->sent_by
                : (int) $chatRow->received_by;

            $userdata = $this->getUserProfile($otherUserId);

            $chatRow->chat_id = $chatRow->id;
            $chatRow->message = $chatRow->last_message;
            $chatRow->date = $chatRow->last_activity;

            $chatRow->user_id = $userdata->user_id ?? $otherUserId;
            $chatRow->first_name = $userdata->first_name ?? '';
            $chatRow->last_name = $userdata->last_name ?? '';
            $chatRow->profile_pic = $userdata->profile_pic ?? '';
        }

        return $payload;
    }

    public function getUserProfile(int $userId): ?object
    {
        return DB::table('users')
            ->select('id AS user_id', 'first_name', 'last_name', 'profile_pic')
            ->where('id', '=', $userId)
            ->first();
    }

    public function getMessageCount(int $chatId, int $current_id, int $readFlag): int
    {
        return (int) DB::table('chat_messages')
            ->where('sent_by', '!=', $current_id)
            ->where('chat_id', '=', $chatId)
            ->where('read_flag', '=', $readFlag)
            ->count();
    }

    /**
     * Ensure a chat exists between two users and return chat id.
     */
    public function enForceChat(array $data): int
    {
        $sentBy = (int) ($data['sent_by'] ?? 0);
        $receivedBy = (int) ($data['received_by'] ?? 0);

        if ($sentBy === 0 || $receivedBy === 0) {
            return 0;
        }

        $existing = DB::table('chats')
            ->where(function ($q) use ($sentBy, $receivedBy) {
                $q->where('sent_by', '=', $sentBy)
                    ->where('received_by', '=', $receivedBy);
            })
            ->orWhere(function ($q) use ($sentBy, $receivedBy) {
                $q->where('sent_by', '=', $receivedBy)
                    ->where('received_by', '=', $sentBy);
            })
            ->first();

        if ($existing) {
            return (int) $existing->id;
        }

        $insData = [
            'sent_by' => $sentBy,
            'received_by' => $receivedBy,
            'last_message_sender' => $sentBy,
            'last_message' => (string) ($data['message'] ?? ''),
            'message_media' => (string) ($data['message_media'] ?? ''),
            'last_activity' => date('Y-m-d H:i:s'),
        ];

        return (int) DB::table('chats')->insertGetId($insData);
    }

    public function autoreplySetting(Request $request): JsonResponse
    {
        $userId = Auth::id();
        if (!$userId) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        DB::table('users')
            ->where('id', '=', $userId)
            ->update([
                'auto_reply' => (int) $request->input('auto_reply', 0),
                'automatic_message' => (string) $request->input('message', ''),
            ]);

        return response()->json(['success' => true, 'message' => 'Setting Saved']);
    }
}
