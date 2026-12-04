<?php

namespace App\Http\Controllers;

use App\Models\Archive;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ArchiveController extends Controller
{
    private const DEFAULT_IMAGE = 'https://images.unsplash.com/photo-1518605368461-1e1e367dc543?auto=format&fit=crop&q=80&w=800';

    public function index(): JsonResponse
    {
        $archives = Archive::query()
            ->latest('id')
            ->get()
            ->map
            ->toFrontendArray()
            ->values();

        return response()->json([
            'archives' => $archives,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'desc' => ['required', 'string'],
            'category' => ['required', Rule::in(Archive::CATEGORIES)],
            'duration' => ['required', 'string', 'max:20'],
            'link' => ['required', 'url', 'max:2048'],
            'badge' => ['required', 'string', 'max:100'],
            'badge_color' => ['required', Rule::in(Archive::BADGE_COLORS)],
            'img' => ['nullable', 'string'],
            'img_file' => ['nullable', 'image', 'max:2048'],
        ]);

        $imagePath = $this->resolveImage($request, null);
        $code = $this->generateUniqueCode($validated['category']);

        $archive = Archive::create([
            'code' => $code,
            'title' => $validated['title'],
            'desc' => $validated['desc'],
            'category' => $validated['category'],
            'duration' => $validated['duration'],
            'link' => $validated['link'],
            'badge' => $validated['badge'],
            'badge_color' => $validated['badge_color'],
            'img' => $imagePath,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Video baru berhasil ditambahkan ke katalog!',
            'archive' => $archive->toFrontendArray(),
        ], 201);
    }

    public function update(Request $request, string $code): JsonResponse
    {
        $archive = Archive::query()->where('code', $code)->firstOrFail();

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'desc' => ['required', 'string'],
            'category' => ['required', Rule::in(Archive::CATEGORIES)],
            'duration' => ['required', 'string', 'max:20'],
            'link' => ['required', 'url', 'max:2048'],
            'badge' => ['required', 'string', 'max:100'],
            'badge_color' => ['required', Rule::in(Archive::BADGE_COLORS)],
            'img' => ['nullable', 'string'],
            'img_file' => ['nullable', 'image', 'max:2048'],
        ]);

        $imagePath = $this->resolveImage($request, $archive->img);

        $archive->update([
            'title' => $validated['title'],
            'desc' => $validated['desc'],
            'category' => $validated['category'],
            'duration' => $validated['duration'],
            'link' => $validated['link'],
            'badge' => $validated['badge'],
            'badge_color' => $validated['badge_color'],
            'img' => $imagePath,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Informasi video berhasil diperbarui!',
            'archive' => $archive->fresh()->toFrontendArray(),
        ]);
    }

    public function destroy(string $code): JsonResponse
    {
        $archive = Archive::query()->where('code', $code)->firstOrFail();

        $this->deleteLocalImageIfExists($archive->img);
        $archive->delete();

        return response()->json([
            'success' => true,
            'message' => 'Video berhasil dihapus dari database.',
        ]);
    }

    private function resolveImage(Request $request, ?string $currentImage): string
    {
        if ($request->hasFile('img_file')) {
            if ($currentImage) {
                $this->deleteLocalImageIfExists($currentImage);
            }

            $storedPath = $request->file('img_file')->store('thumbnails', 'public');

            return '/storage/' . $storedPath;
        }

        $inputImg = trim((string) $request->input('img', ''));
        if ($inputImg !== '') {
            if ($currentImage && $currentImage !== $inputImg) {
                $this->deleteLocalImageIfExists($currentImage);
            }

            return $inputImg;
        }

        return $currentImage ?: self::DEFAULT_IMAGE;
    }

    private function deleteLocalImageIfExists(string $img): void
    {
        if (str_starts_with($img, '/storage/thumbnails/')) {
            $relativePath = ltrim(substr($img, strlen('/storage/')), '/');
            Storage::disk('public')->delete($relativePath);
        }
    }

    private function generateUniqueCode(string $category): string
    {
        $prefix = strtoupper(substr($category, 0, 3));

        do {
            $code = $prefix . str_pad((string) random_int(0, 999), 3, '0', STR_PAD_LEFT);
        } while (Archive::query()->where('code', $code)->exists());

        return $code;
    }
}
