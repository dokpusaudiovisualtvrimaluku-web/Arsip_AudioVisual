<?php

namespace App\Http\Controllers;

use App\Models\LiveChat;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LiveChatController extends Controller
{
    public function index(): JsonResponse
    {
        $chats = LiveChat::query()
            ->latest('id')
            ->take(50)
            ->get()
            ->reverse()
            ->values()
            ->map(fn (LiveChat $chat) => [
                'id' => $chat->id,
                'sender' => $chat->sender_name,
                'message' => $chat->message,
                'isMine' => $chat->user_id === Auth::id(),
            ]);

        return response()->json([
            'liveChats' => $chats,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:500'],
        ]);

        $user = $request->user();

        $chat = LiveChat::create([
            'user_id' => $user?->id,
            'sender_name' => $user?->name ?? 'Anda',
            'message' => trim($validated['message']),
        ]);

        return response()->json([
            'success' => true,
            'chat' => [
                'id' => $chat->id,
                'sender' => $chat->sender_name,
                'message' => $chat->message,
                'isMine' => true,
            ],
        ], 201);
    }
}
