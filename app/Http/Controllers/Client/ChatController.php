<?php
namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\ChatMessage;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    public function index()
    {
        return view('client.chat.index');
    }

    public function send(Request $request)
    {
        $request->validate(['message' => 'required|string|max:1000']);

        ChatMessage::create([
            'user_id'  => auth()->id(),
            'message'  => $request->message,
            'is_admin' => false,
            'read'     => false,
        ]);

        return response()->json(['status' => 'sent']);
    }

    public function getMessages()
    {
        $messages = ChatMessage::where('user_id', auth()->id())
            ->orderBy('created_at')->get();

        // Marquer les messages admin comme lus
        ChatMessage::where('user_id', auth()->id())
            ->where('is_admin', true)
            ->where('read', false)
            ->update(['read' => true]);

        return response()->json($messages);
    }
}