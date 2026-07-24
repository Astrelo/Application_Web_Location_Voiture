<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ChatMessage;
use App\Models\User;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    public function index()
    {
        // Tous les clients qui ont envoyé des messages
        $clients = User::whereHas('chatMessages', function($q) {
            $q->where('is_admin', false);
        })->withCount(['chatMessages as unread_count' => function($q) {
            $q->where('is_admin', false)->where('read', false);
        }])->get();

        return view('admin.chat.index', compact('clients'));
    }

    public function conversation(User $user)
    {
        $messages = ChatMessage::where('user_id', $user->id)
            ->orderBy('created_at')->get();

        // Marquer comme lus
        ChatMessage::where('user_id', $user->id)
            ->where('is_admin', false)
            ->where('read', false)
            ->update(['read' => true]);

        return view('admin.chat.conversation', compact('user', 'messages'));
    }

    public function send(Request $request, User $user)
    {
        $request->validate(['message' => 'required|string|max:1000']);

        ChatMessage::create([
            'user_id'  => $user->id,
            'message'  => $request->message,
            'is_admin' => true,
            'read'     => false,
        ]);

        return response()->json(['status' => 'sent']);
    }
}