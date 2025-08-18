<?php

namespace App\Http\Controllers;

use App\Models\ChatMessage;
use App\Traits\MailsendTrait;
use App\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ChatMessageController extends Controller
{
    use MailsendTrait;

    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Base query for the thread between the auth user and $otherUserId.
     * Ensures proper grouping of OR conditions and delete flags.
     */
    protected function threadQuery(int $otherUserId)
    {
        $authId = Auth::id();

        return ChatMessage::where(function ($q) use ($authId, $otherUserId) {
            // (auth -> other) AND not deleted by sender
            $q->where([
                ['sent_by', $authId],
                ['received_by', $otherUserId],
                ['deleted_sent_by', null],
            ])
            // OR (other -> auth) AND not deleted by receiver
            ->orWhere(function ($q) use ($authId, $otherUserId) {
                $q->where([
                    ['sent_by', $otherUserId],
                    ['received_by', $authId],
                    ['deleted_received_by', null],
                ]);
            });
        });
    }

    /**
     * Mark all messages in a direction as read.
     */
    protected function markAsRead(int $fromUserId, int $toUserId): void
    {
        DB::table('chat_messages')
            ->where('sent_by', $fromUserId)
            ->where('received_by', $toUserId)
            ->update(['read_flag' => 1]);
    }

    /**
     * Load the chat thread and initial HTML render.
     */
    public function chat(int $id)
    {
        $receiver = User::findOrFail($id);

        $messages = $this->threadQuery($id)
            ->orderBy('created_at', 'asc')
            ->get();

        if ($messages->isNotEmpty()) {
            // mark receiver -> auth as read
            $this->markAsRead($id, Auth::id());

            $data = [
                'html'        => view('frontend.chat-message.chat-message-render', compact('receiver', 'messages'))->render(),
                'receiver_id' => $receiver->id,
                'lmi'         => (int) $messages->last()->id,
            ];

            return response()->json($data);
        }

        return response()->json(['html' => '', 'receiver_id' => $receiver->id, 'lmi' => null]);
    }

    /**
     * Refresh messages newer than last message id ($lmi) in this thread.
     */
    public function refreshMessage(int $lmi, int $rec)
    {
        $receiver = User::findOrFail($rec);

        $messages = $this->threadQuery($rec)
            ->where('id', '>', (int) $lmi)
            ->orderBy('created_at', 'asc')
            ->get();

        if ($messages->isNotEmpty()) {
            // mark receiver -> auth as read
            $this->markAsRead($rec, Auth::id());

            $data = [
                'html'        => view('frontend.chat-message.chat-message-refresh-render', compact('messages', 'receiver'))->render(),
                'receiver_id' => $receiver->id,
                'lmi'         => (int) $messages->last()->id,
            ];

            return response()->json($data);
        }

        return response()->json(['html' => '', 'receiver_id' => $receiver->id, 'lmi' => (int) $lmi]);
    }

    /**
     * Send a message (text and/or file).
     */
    public function sendMessage(Request $request)
    {
        $request->validate([
            'received_by'   => ['required', 'integer', 'exists:users,id'],
            'message'       => ['nullable', 'string', 'max:5000'],
            'message_file'  => ['nullable', 'file', 'max:20480'], // 20MB; adjust as needed
        ]);

        if (!$request->filled('message') && !$request->hasFile('message_file')) {
            return response()->json(['error' => 'Message or file is required.'], 422);
        }

        $mess               = new ChatMessage();
        $mess->sent_by      = Auth::id();
        $mess->received_by  = (int) $request->received_by;
        $mess->message      = (string) $request->input('message', '');

        // Keep existing public path convention (so old front-end doesn’t break)
        if ($file = $request->file('message_file')) {
            $dir = 'uploads/message-media';
            if (!is_dir(public_path($dir))) {
                @mkdir(public_path($dir), 0755, true);
            }

            $original = preg_replace('/\s+/', '-', $file->getClientOriginalName());
            $name     = Auth::id() . '-' . now()->format('YmdHis') . $original;
            $file->move(public_path($dir), $name);

            $mess->message_media = $dir . '/' . $name;
        }

        $mess->save();

        // Email notify if recipient is offline
        if (!Cache::get('user_is_online_' . $mess->received_by)) {
            $message_to   = User::find($mess->received_by); // recipient
            $message_from = User::find($mess->sent_by);     // sender

            if ($message_to && $message_from) {
                $email = [
                    'from'      => $message_from->email,
                    'to'        => $message_to->email,
                    'to_name'   => trim(($message_to->first_name ?? '') . ' ' . ($message_to->last_name ?? '')),
                    'from_name' => trim(($message_from->first_name ?? '') . ' ' . ($message_from->last_name ?? '')),
                    'content'   => strip_tags((string) $request->message),
                ];
                $this->triggerMessageEmail($email);
            }
        }

        // augment for renderer
        $mess->profile_pic = optional(Auth::user())->profile_pic;

        $data = [
            'html' => view('frontend.chat-message.chat-message-send-render', compact('mess'))->render(),
            'lmi'  => (int) $mess->id,
        ];

        return response()->json($data);
    }

    /**
     * Unread inbox summary grouped by sender with counts.
     */
    public function getInboxMessage($cond)
    {
        $authId = Auth::id();

        $messages = ChatMessage::join('users', 'users.id', '=', 'chat_messages.sent_by')
            ->where('chat_messages.received_by', $authId)
            ->whereNull('chat_messages.deleted_received_by')
            ->where('chat_messages.read_flag', 0)
            ->select([
                'chat_messages.sent_by',
                DB::raw('MAX(chat_messages.id) as last_id'),
                DB::raw('MAX(chat_messages.created_at) as last_created_at'),
                DB::raw('COUNT(*) as message_count'),
                'users.id as user_id',
                'users.username',
                'users.profile_pic',
            ])
            ->groupBy('chat_messages.sent_by', 'users.id', 'users.username', 'users.profile_pic')
            ->orderByDesc(DB::raw('MAX(chat_messages.created_at)'))
            ->get();

        $data['count']    = $messages->sum('message_count');
        $data['messages'] = $messages;

        if ($messages->isNotEmpty()) {
            $data['messages'] = view('frontend.chat-message.chat-inbox-render', compact('data', 'cond'))->render();
            return response()->json($data);
        }

        return response()->json(['state' => false]);
    }

    /**
     * Delete a single message from the current user’s view (soft-delete flags).
     */
    public function deleteInboxMessage(int $id)
    {
        $authId = Auth::id();

        // try sender side first
        $row = ChatMessage::where('id', $id)->where('sent_by', $authId)->first();
        if ($row) {
            $row->deleted_sent_by = now();
            $row->save();
            return response()->json($row);
        }

        // else receiver side
        $row = ChatMessage::where('id', $id)->where('received_by', $authId)->first();
        if ($row) {
            $row->deleted_received_by = now();
            $row->save();
            return response()->json($row);
        }

        return response()->json(['state' => false], 404);
    }

    /**
     * Bulk delete messages (soft-delete flags) for the current user.
     */
    public function checkDeleteInboxMessage(Request $request)
    {
        $ids = (array) $request->input('sid', []);
        if (empty($ids)) {
            return response()->json(['state' => false, 'error' => 'No ids supplied'], 422);
        }

        $authId = Auth::id();

        ChatMessage::whereIn('id', $ids)
            ->where('sent_by', $authId)
            ->update(['deleted_sent_by' => now()]);

        ChatMessage::whereIn('id', $ids)
            ->where('received_by', $authId)
            ->update(['deleted_received_by' => now()]);

        return response()->json(['state' => true]);
    }

    /**
     * All users who have sent messages to the auth user (latest first).
     */
    public function getAllUser()
    {
        $authId   = Auth::id();
        $messages = ChatMessage::join('users', 'users.id', '=', 'chat_messages.sent_by')
            ->where('chat_messages.received_by', $authId)
            ->whereNull('chat_messages.deleted_received_by')
            ->orderBy('chat_messages.created_at', 'desc')
            ->select('chat_messages.*', 'users.username', 'users.profile_pic', 'users.role_id', 'users.public_profile')
            ->get();

        if ($messages->isNotEmpty()) {
            return view('frontend.chat-message.chat-message-user-render', compact('messages'))->render();
        }

        return response()->json(['state' => false]);
    }

    public function getAllReadMsg()
    {
        $authId   = Auth::id();
        $messages = ChatMessage::join('users', 'users.id', '=', 'chat_messages.sent_by')
            ->where('chat_messages.received_by', $authId)
            ->where('chat_messages.read_flag', 1)
            ->whereNull('chat_messages.deleted_received_by')
            ->orderBy('chat_messages.created_at', 'desc')
            ->select('chat_messages.*', 'users.username', 'users.profile_pic', 'users.role_id', 'users.public_profile')
            ->get();

        if ($messages->isNotEmpty()) {
            return view('frontend.chat-message.chat-message-user-render', compact('messages'))->render();
        }

        return response()->json(['state' => false]);
    }

    public function getAllUnreadMsg()
    {
        $authId   = Auth::id();
        $messages = ChatMessage::join('users', 'users.id', '=', 'chat_messages.sent_by')
            ->where('chat_messages.received_by', $authId)
            ->where('chat_messages.read_flag', 0)
            ->whereNull('chat_messages.deleted_received_by')
            ->orderBy('chat_messages.created_at', 'desc')
            ->select('chat_messages.*', 'users.username', 'users.profile_pic', 'users.role_id', 'users.public_profile')
            ->get();

        if ($messages->isNotEmpty()) {
            return view('frontend.chat-message.chat-message-user-render', compact('messages'))->render();
        }

        return response()->json(['state' => false]);
    }

    /**
     * Auto-reply for users who have auto_reply enabled.
     */
    public function sendAutoMessage()
    {
        $users = User::where('auto_reply', 1)->select('id', 'automatic_message')->get();

        foreach ($users as $user) {
            $message = ChatMessage::where('received_by', $user->id)->latest()->first();
            if (!$message) {
                continue;
            }

            if (
                $message->auto_reply === null &&
                $message->read_flag == 0 &&
                Carbon::parse($message->created_at)->addHours(24)->lte(now())
            ) {
                // mark the received message as auto-replied
                $message->auto_reply = 1;
                $message->save();

                // send auto reply
                ChatMessage::create([
                    'message'      => (string) $user->automatic_message,
                    'sent_by'      => $message->received_by,
                    'received_by'  => $message->sent_by,
                    'auto_reply'   => 1,
                    'read_flag'    => 0,
                ]);
            }
        }

        return response()->json(['state' => true]);
    }
}
