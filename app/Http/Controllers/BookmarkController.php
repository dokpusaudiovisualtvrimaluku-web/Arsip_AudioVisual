<?php

namespace App\Http\Controllers;

use App\Models\Archive;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BookmarkController extends Controller
{
    public function toggle(Request $request, string $code): JsonResponse
    {
        $archive = Archive::query()->where('code', $code)->firstOrFail();
        $user = $request->user();

        $result = $user->bookmarkedArchives()->toggle($archive->id);
        $saved = count($result['attached']) > 0;

        $bookmarks = $user->bookmarkedArchives()
            ->get()
            ->map
            ->toFrontendArray()
            ->values();

        return response()->json([
            'success' => true,
            'saved' => $saved,
            'message' => $saved
                ? 'Video ditambahkan ke playlist.'
                : 'Video dihapus dari playlist.',
            'bookmarks' => $bookmarks,
        ]);
    }
}
