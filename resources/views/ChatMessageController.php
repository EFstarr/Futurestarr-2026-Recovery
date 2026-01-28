<?php

namespace App\Http\Controllers;

use App\Models\ChatMessage;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ChatMessageController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Fetch full chat thread + mark inbound as read.
     * Returns JSON payload consumed by legacy/loader or app-v2.
     */
    public function chat(int $id)
    {
        $receiver = User::query()->findOrFail($id);

        $messages = ChatMessage::query()
            ->where(function ($q) use ($id) {
                $q->where('sent_by', Auth::id())
                    ->where('received_by', $id)
                    ->whereNull('deleted_sent_by');
            })
            ->orWhere(function ($q) use ($id) {
                $q->where('sent_by', $id)
                    ->where('received_by', Auth::id())
                    ->whereNull('deleted_received_by');
            })
            ->orderBy('created_at', 'asc')
            ->get();

        if ($messages->isEmpty()) {
            return response()->json([
                'html' => '',
                'receiver_id' => $receiver->id,
                'lmi' => null,
            ]);
        }

        // Mark inbound unread as read (single update; safe + fast)
        ChatMessage::query()
            ->where('sent_by', $receiver->id)
            ->where('received_by', Auth::id())
            ->where('read_flag', 0)
            ->update(['read_flag' => 1]);

        return response()->json([
            'html' => view('frontend.chat-message.chat-message-render', [
                'receiver' => $receiver,
                'messages' => $messages,
            ])->render(),
            'receiver_id' => $receiver->id,
            'lmi' => $messages->last()->id, // last message id in ascending set
        ]);
    }

    /**
     * Fetch messages newer than last message id (LMI) and mark inbound as read.
     */
    public function refreshMessage(int $lmi, int $rec)
    {
        $receiver = User::query()->findOrFail($rec);

        $messages = ChatMessage::query()
            ->where('id', '>', $lmi)
            ->where(function ($q) use ($rec) {
                $q->where(function ($a) use ($rec) {
                    $a->where('sent_by', Auth::id())
                        ->where('received_by', $rec)
                        ->whereNull('deleted_sent_by');
                })->orWhere(function ($b) use ($rec) {
                    $b->where('sent_by', $rec)
                        ->where('received_by', Auth::id())
                        ->whereNull('deleted_received_by');
                });
            })
            ->orderBy('created_at', 'asc')
            ->get();

        if ($messages->isEmpty()) {
            return response()->json([
                'html' => '',
                'receiver_id' => $receiver->id,
                'lmi' => $lmi,
            ]);
        }

        ChatMessage::query()
            ->where('sent_by', $receiver->id)
            ->where('received_by', Auth::id())
            ->where('read_flag', 0)
            ->update(['read_flag' => 1]);

        return response()->json([
            'html' => view('frontend.chat-message.chat-message-refresh-render', [
                'messages' => $messages,
                'receiver' => $receiver,
            ])->render(),
            'receiver_id' => $receiver->id,
            'lmi' => $messages->last()->id,
        ]);
    }

    /**
     * Send a chat message (+ optional file).
     * 2026: validate inputs, store media via Storage, return JSON-safe payload.
     */
    public function sendMessage(Request $request)
    {
        $validated = $request->validate([
            'received_by'   => ['required', 'integer', 'exists:users,id', 'not_in:' . Auth::id()],
            'message'       => ['nullable', 'string', 'max:5000'],
            'message_file'  => ['nullable', 'file', 'max:10240', 'mimes:jpg,jpeg,png,gif,webp,mp4,mov,pdf,doc,docx'],
        ]);

        // Require at least text or a file (prevents empty spam records)
        if (blank($validated['message'] ?? null) && !$request->hasFile('message_file')) {
            return response()->json([
                'ok' => false,
                'error' => 'Message cannot be empty.',
            ], 422);
        }

        $mess = new ChatMessage();
        $mess->sent_by = Auth::id();
        $mess->received_by = (int) $validated['received_by'];
        $mess->message = $validated['message'] ?? null;

        if ($request->hasFile('message_file')) {
            $file = $request->file('message_file');

            // Storage path: storage/app/public/uploads/message-media/...
            $original = $file->getClientOriginalName();
            $safeName = Str::slug(pathinfo($original, PATHINFO_FILENAME));
            $ext = strtolower($file->getClientOriginalExtension() ?: 'bin');

            $finalName = Auth::id() . '-' . now()->format('YmdHis') . '-' . $safeName . '.' . $ext;

            $storedPath = $file->storeAs('uploads/message-media', $finalName, 'public');

            // Persist as public URL path (keeps legacy blade renders working)
            $mess->message_media = 'storage/' . $storedPath;
        }

        $mess->read_flag = 0;
        $mess->save();

        // Add sender profile pic for legacy renderer compatibility (non-persisted helper)
        $mess->profile_pic = Auth::user()->profile_pic;

        return response()->json([
            'ok' => true,
            'message' => $mess,
        ]);
    }

    /**
     * Inbox unread counts grouped by sender (no double counting).
     */
    public function getInboxMessage()
    {
        $base = ChatMessage::query()
            ->join('users', 'chat_messages.sent_by', '=', 'users.id')
            ->where('chat_messages.received_by', Auth::id())
            ->where('chat_messages.read_flag', 0)
            ->select([
                'chat_messages.sent_by',
                'users.first_name',
                'users.last_name',
                'users.profile_pic',
                DB::raw('COUNT(chat_messages.id) as message_count'),
                DB::raw('MAX(chat_messages.created_at) as last_at'),
            ])
            ->groupBy('chat_messages.sent_by', 'users.first_name', 'users.last_name', 'users.profile_pic')
            ->orderByDesc('last_at');

        return response()->json([
            'count' => (int) $base->get()->sum('message_count'),
            'messages' => $base->get(),
        ]);
    }

    /**
     * Soft-delete a message for the current user only.
     */
    public function deleteInboxMessage(int $id)
    {
        $now = now();

        $msg = ChatMessage::query()
            ->where('id', $id)
            ->where(function ($q) {
                $q->where('sent_by', Auth::id())
                  ->orWhere('received_by', Auth::id());
            })
            ->firstOrFail();

        if ((int) $msg->sent_by === (int) Auth::id()) {
            $msg->deleted_sent_by = $now;
        }

        if ((int) $msg->received_by === (int) Auth::id()) {
            $msg->deleted_received_by = $now;
        }

        $msg->save();

        return response()->json([
            'ok' => true,
            'message' => $msg,
        ]);
    }

    /**
     * Get all conversation messages for the current user (sent or received),
     * excluding messages deleted by the viewing side.
     */
    public function getAllUser()
    {
        $messages = ChatMessage::query()
            ->join('users', 'chat_messages.sent_by', '=', 'users.id')
            ->select('chat_messages.*', 'users.first_name', 'users.last_name', 'users.profile_pic')
            ->where(function ($q) {
                $q->where(function ($a) {
                    $a->where('chat_messages.sent_by', Auth::id())
                      ->whereNull('chat_messages.deleted_sent_by');
                })->orWhere(function ($b) {
                    $b->where('chat_messages.received_by', Auth::id())
                      ->whereNull('chat_messages.deleted_received_by');
                });
            })
            ->orderByDesc('chat_messages.created_at')
            ->get();

        return response()->json($messages);
    }

    public function getAllReadMsg()
    {
        $messages = ChatMessage::query()
            ->join('users', 'chat_messages.sent_by', '=', 'users.id')
            ->select('chat_messages.*', 'users.first_name', 'users.last_name', 'users.profile_pic')
            ->where('chat_messages.received_by', Auth::id())
            ->where('chat_messages.read_flag', 1)
            ->orderByDesc('chat_messages.created_at')
            ->get();

        return response()->json($messages);
    }

    public function getAllUnreadMsg()
    {
        $messages = ChatMessage::query()
            ->join('users', 'chat_messages.sent_by', '=', 'users.id')
            ->select('chat_messages.*', 'users.first_name', 'users.last_name', 'users.profile_pic')
            ->where('chat_messages.received_by', Auth::id())
            ->where('chat_messages.read_flag', 0)
            ->orderByDesc('chat_messages.created_at')
            ->get();

        return response()->json($messages);
    }
}
