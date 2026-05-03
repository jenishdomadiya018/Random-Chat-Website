<?php

namespace App\Http\Controllers;

use App\Events\MessageSent;
use App\Events\PartnerDisconnected;
use App\Events\UserMatched;
use App\Events\MessageUpdated;
use App\Events\MessageDeleted;
use App\Models\Chat;
use App\Models\ChatQueue;
use App\Models\Message;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    public function index()
    {
        return view('chat.index');
    }

    public function find()
    {
        $user = auth()->user();

        // 1. Check if user is already in an active chat
        $activeChat = Chat::where('status', 'active')
            ->where(function ($query) use ($user) {
                $query->where('user1_id', $user->id)
                      ->orWhere('user2_id', $user->id);
            })->first();

        if ($activeChat) {
            return response()->json(['chat_id' => $activeChat->id]);
        }

        // 2. See if anyone is waiting in queue (not me)
        $waitingUser = ChatQueue::where('user_id', '!=', $user->id)->oldest()->first();

        if ($waitingUser) {
            // Match found! Create a chat
            $chat = Chat::create([
                'user1_id' => $waitingUser->user_id,
                'user2_id' => $user->id,
                'status' => 'active',
            ]);

            // Remove waiting user from queue
            $waitingUser->delete();
            ChatQueue::where('user_id', $user->id)->delete();

            // Broadcast to the waiting user that they have matched
            broadcast(new UserMatched($chat->id, $waitingUser->user_id));

            return response()->json(['chat_id' => $chat->id]);
        } else {
            // Join queue
            ChatQueue::firstOrCreate(['user_id' => $user->id]);
            return response()->json(['status' => 'waiting']);
        }
    }

    public function loadMessages($chatId)
    {
        $chat = Chat::findOrFail($chatId);
        if ($chat->user1_id !== auth()->id() && $chat->user2_id !== auth()->id()) {
            abort(403);
        }
        return $chat->messages()->with('sender:id,name')->latest()->take(75)->get()->reverse()->values();
    }

    public function message(Request $request)
    {
        $request->validate([
            'chat_id' => 'required|exists:chats,id',
            'message' => 'nullable|string|max:1000',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120'
        ]);

        if (empty($request->message) && !$request->hasFile('image')) {
            return response()->json(['error' => 'Please provide a message or an image.'], 422);
        }

        $chat = Chat::findOrFail($request->chat_id);
        
        if ($chat->status === 'closed') {
            return response()->json(['error' => 'Chat is closed'], 400);
        }

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('chat_images', 'public');
        }

        $message = Message::create([
            'chat_id' => $chat->id,
            'sender_id' => auth()->id(),
            'message' => $request->message ?? '',
            'image_path' => $imagePath,
        ]);

        broadcast(new MessageSent($message))->toOthers();

        return response()->json($message->load('sender:id,name'));
    }

    public function leave(Request $request)
    {
        $request->validate(['chat_id' => 'required|exists:chats,id']);
        $chat = Chat::findOrFail($request->chat_id);

        if ($chat->status === 'active') {
            $chat->update(['status' => 'closed']);
            broadcast(new PartnerDisconnected($chat->id))->toOthers();
        }

        return response()->json(['status' => 'left']);
    }

    public function cancelWait()
    {
        ChatQueue::where('user_id', auth()->id())->delete();
        return response()->json(['status' => 'canceled']);
    }
    public function updateMessage(Request $request, Message $message)
    {
        $request->validate(['message' => 'required|string|max:1000']);

        if ($message->sender_id !== auth()->id()) {
            return response()->json(['error' => 'Not authorized'], 403);
        }

        $chat = Chat::findOrFail($message->chat_id);
        if ($chat->status !== 'active') {
            return response()->json(['error' => 'Chat is closed'], 400);
        }

        $message->update([
            'message' => $request->message,
            'is_edited' => true,
        ]);

        broadcast(new MessageUpdated($message->load('sender:id,name')))->toOthers();

        return response()->json($message);
    }

    public function deleteMessage(Message $message)
    {
        if ($message->sender_id !== auth()->id()) {
            return response()->json(['error' => 'Not authorized'], 403);
        }

        $chat = Chat::findOrFail($message->chat_id);
        if ($chat->status !== 'active') {
            return response()->json(['error' => 'Chat is closed'], 400);
        }

        $message->update([
            'message' => 'This message was deleted',
            'is_deleted' => true,
            'image_path' => null, // Remove the image reference
        ]);

        broadcast(new MessageDeleted($message->load('sender:id,name')))->toOthers();

        return response()->json($message);
    }
}
