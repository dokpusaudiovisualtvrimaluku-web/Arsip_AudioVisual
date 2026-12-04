<?php

namespace App\Http\Controllers;

use App\Models\Archive;
use App\Models\LiveChat;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login(Request $request): JsonResponse
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials, true)) {
            return response()->json([
                'success' => false,
                'message' => 'Username atau kata sandi tidak valid!',
            ], 401);
        }

        $request->session()->regenerate();

        $user = Auth::user();

        $archives = Archive::query()->latest('id')->get()->map->toFrontendArray()->values();
        $bookmarks = $user->bookmarkedArchives()->get()->map->toFrontendArray()->values();
        $liveChats = LiveChat::query()->latest('id')->take(50)->get()->reverse()->values()->map(fn (LiveChat $chat) => [
            'id' => $chat->id,
            'sender' => $chat->sender_name,
            'message' => $chat->message,
            'isMine' => $chat->user_id === $user->id,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Autentikasi berhasil. Selamat datang di Portal Dokpus Audio Visual TVRI Maluku.',
            'csrf_token' => csrf_token(),
            'user' => [
                'name' => $user->name,
                'username' => $user->username,
            ],
            'archives' => $archives,
            'bookmarks' => $bookmarks,
            'liveChats' => $liveChats,
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->json([
            'success' => true,
            'message' => 'Aplikasi terkunci. Anda telah keluar.',
            'csrf_token' => csrf_token(),
        ]);
    }
}
