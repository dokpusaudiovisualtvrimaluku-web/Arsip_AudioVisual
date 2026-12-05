<?php

namespace App\Http\Controllers;

use App\Models\Archive;
use App\Models\LiveChat;
use App\Support\ArchivalCompliance;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;

class DokpusController extends Controller
{
    public function index(): View
    {
        $isAuthenticated = Auth::check();
        $allowedClassifications = ArchivalCompliance::allowedClassifications(Auth::user(), 'dokpus');

        $archives = $isAuthenticated
            ? Archive::query()
                ->whereIn('security_classification', $allowedClassifications)
                ->latest('id')
                ->get()
                ->map
                ->toFrontendArray()
                ->values()
            : collect();

        $bookmarks = $isAuthenticated
            ? Auth::user()
                ->bookmarkedArchives()
                ->whereIn('security_classification', $allowedClassifications)
                ->get()
                ->map
                ->toFrontendArray()
                ->values()
            : collect();

        $liveChats = $isAuthenticated
            ? LiveChat::query()->latest('id')->take(50)->get()->reverse()->values()->map(fn (LiveChat $chat) => [
                'id' => $chat->id,
                'sender' => $chat->sender_name,
                'message' => $chat->message,
                'isMine' => $chat->user_id === Auth::id(),
            ])
            : collect();

        return view('dokpus.index', [
            'isAuthenticated' => $isAuthenticated,
            'initialArchives' => $archives,
            'initialBookmarks' => $bookmarks,
            'initialLiveChats' => $liveChats,
        ]);
    }
}
