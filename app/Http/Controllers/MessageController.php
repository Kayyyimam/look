<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Illuminate\Support\Facades\Storage;

class MessageController extends Controller
{
    /**
     * Display user's conversations
     */
    public function index()
    {
        $userId = Auth::id();

        $conversations = Conversation::where(function ($query) use ($userId) {
                $query->where('user1_id', $userId)
                      ->orWhere('user2_id', $userId);
            })
            ->with(['user1', 'user2', 'lastMessage'])
            ->withCount(['messages as unread_count' => function ($query) use ($userId) {
                $query->where('receiver_id', $userId)
                      ->whereNull('read_at');
            }])
            ->orderBy('updated_at', 'desc')
            ->get()
            ->map(function ($conversation) use ($userId) {
                // Get the other participant
                $conversation->otherUser = $conversation->user1_id === $userId
                    ? $conversation->user2
                    : $conversation->user1;
                return $conversation;
            });

        return Inertia::render('Messages/Index', [
            'conversations' => $conversations,
        ]);
    }

    /**
     * Show conversation with a user
     */
    public function show(User $user)
    {
        $currentUserId = Auth::id();

        // Find or create conversation
        $conversation = Conversation::where(function ($query) use ($currentUserId, $user) {
            $query->where('user1_id', $currentUserId)->where('user2_id', $user->id);
        })->orWhere(function ($query) use ($currentUserId, $user) {
            $query->where('user1_id', $user->id)->where('user2_id', $currentUserId);
        })->first();

        if (!$conversation) {
            $conversation = Conversation::create([
                'user1_id' => $currentUserId,
                'user2_id' => $user->id,
            ]);
        }

        // Get messages
        $messages = $conversation->messages()
            ->with(['sender', 'receiver'])
            ->orderBy('created_at', 'asc')
            ->get();

        // Mark messages as read
        $conversation->messages()
            ->where('receiver_id', $currentUserId)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return Inertia::render('Messages/Show', [
            'conversation' => $conversation,
            'otherUser' => $user,
            'messages' => $messages,
        ]);
    }

    /**
     * Send a message
     */
    public function store(Request $request, User $user)
    {
        $validated = $request->validate([
            'message' => 'required_without:attachment|string|max:2000',
            'attachment' => 'nullable|file|max:10240|mimes:jpg,jpeg,png,pdf,doc,docx,zip',
        ]);

        $currentUserId = Auth::id();

        // Find or create conversation
        $conversation = Conversation::where(function ($query) use ($currentUserId, $user) {
            $query->where('user1_id', $currentUserId)->where('user2_id', $user->id);
        })->orWhere(function ($query) use ($currentUserId, $user) {
            $query->where('user1_id', $user->id)->where('user2_id', $currentUserId);
        })->first();

        if (!$conversation) {
            $conversation = Conversation::create([
                'user1_id' => $currentUserId,
                'user2_id' => $user->id,
            ]);
        }

        // Handle file attachment
        $attachmentPath = null;
        $attachmentName = null;
        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $attachmentPath = $file->store('message-attachments', 'public');
            $attachmentName = $file->getClientOriginalName();
        }

        // Create message
        $message = Message::create([
            'conversation_id' => $conversation->id,
            'sender_id' => $currentUserId,
            'receiver_id' => $user->id,
            'message' => $validated['message'] ?? null,
            'attachment' => $attachmentPath,
            'attachment_name' => $attachmentName,
        ]);

        // Update conversation timestamp
        $conversation->touch();

        return redirect()->back();
    }

    /**
     * Mark message as read
     */
    public function markAsRead(Message $message)
    {
        if ($message->receiver_id !== Auth::id()) {
            abort(403);
        }

        $message->update(['read_at' => now()]);

        return response()->json(['success' => true]);
    }

    /**
     * Get unread messages count
     */
    public function unreadCount()
    {
        $count = Message::where('receiver_id', Auth::id())
            ->whereNull('read_at')
            ->count();

        return response()->json(['count' => $count]);
    }
}
