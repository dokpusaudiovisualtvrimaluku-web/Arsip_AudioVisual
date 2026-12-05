<?php

namespace App\Http\Controllers;

use App\Models\Archive;
use App\Models\ArchiveAuditLog;
use App\Support\ArchivalCompliance;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ArchiveController extends Controller
{
    private const DEFAULT_IMAGE = 'https://images.unsplash.com/photo-1518605368461-1e1e367dc543?auto=format&fit=crop&q=80&w=800';

    public function index(): JsonResponse
    {
        $allowed = ArchivalCompliance::allowedClassifications(Auth::user(), 'dokpus');

        $archives = Archive::query()
            ->whereIn('security_classification', $allowed)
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
            'classification_code' => ['nullable', 'string', 'max:40'],
            'broadcast_date' => ['nullable', 'date'],
            'file_format' => ['nullable', 'string', 'max:30'],
            'resolution' => ['nullable', 'string', 'max:60'],
            'copyright_license' => ['nullable', 'string', 'max:180'],
            'responsible_person' => ['nullable', 'string', 'max:120'],
            'security_classification' => ['nullable', Rule::in(array_keys(ArchivalCompliance::SECURITY_CLASSIFICATIONS))],
            'active_retention_years' => ['nullable', 'integer', 'min:0', 'max:100'],
            'inactive_retention_years' => ['nullable', 'integer', 'min:0', 'max:100'],
            'retention_until' => ['nullable', 'date'],
            'final_disposition' => ['nullable', Rule::in(array_keys(ArchivalCompliance::FINAL_DISPOSITIONS))],
        ]);

        $securityClass = $validated['security_classification'] ?? 'biasa';
        if (! ArchivalCompliance::canAccess(Auth::user(), $securityClass, 'dokpus')) {
            ArchiveAuditLog::record($request, 'dokpus', 'AKSES_DITOLAK', 'Archive', null, $validated['title'], 'Percobaan input arsip melebihi klasifikasi keamanan akun.', $securityClass);

            return response()->json([
                'success' => false,
                'message' => 'Akses ditolak: Jabatan Anda tidak berwenang menetapkan klasifikasi keamanan '.ArchivalCompliance::SECURITY_CLASSIFICATIONS[$securityClass].'.',
            ], 403);
        }

        $imagePath = $this->resolveImage($request, null);
        $code = $this->generateUniqueCode($validated['category']);
        $activeYears = (int) ($validated['active_retention_years'] ?? 2);
        $inactiveYears = (int) ($validated['inactive_retention_years'] ?? 3);
        $broadcastDate = $validated['broadcast_date'] ?? now()->format('Y-m-d');
        $retentionUntil = $validated['retention_until'] ?? ArchivalCompliance::computeRetentionUntil($broadcastDate, $activeYears, $inactiveYears);
        $checksum = $this->computeThumbnailChecksum($imagePath);

        $archive = Archive::create([
            'code' => $code,
            'classification_code' => $validated['classification_code'] ?? $this->defaultClassificationCode($validated['category']),
            'title' => $validated['title'],
            'desc' => $validated['desc'],
            'category' => $validated['category'],
            'duration' => $validated['duration'],
            'broadcast_date' => $broadcastDate,
            'file_format' => strtoupper((string) ($validated['file_format'] ?? 'MP4')),
            'resolution' => $validated['resolution'] ?? '1920 × 1080',
            'copyright_license' => $validated['copyright_license'] ?? 'Hak Cipta LPP TVRI Stasiun Maluku',
            'responsible_person' => $validated['responsible_person'] ?? Auth::user()?->name,
            'security_classification' => $securityClass,
            'active_retention_years' => $activeYears,
            'inactive_retention_years' => $inactiveYears,
            'retention_until' => $retentionUntil,
            'final_disposition' => $validated['final_disposition'] ?? 'dinilai_kembali',
            'file_checksum' => $checksum,
            'checksum_verified_at' => $checksum ? now() : null,
            'link' => $validated['link'],
            'badge' => $validated['badge'],
            'badge_color' => $validated['badge_color'],
            'img' => $imagePath,
        ]);

        ArchiveAuditLog::record($request, 'dokpus', 'TAMBAH_ARSIP', 'Archive', $archive->id, $archive->code, 'Menambahkan arsip "'.$archive->title.'"', $securityClass);

        return response()->json([
            'success' => true,
            'message' => 'Video baru berhasil ditambahkan ke katalog!',
            'archive' => $archive->toFrontendArray(),
        ], 201);
    }

    public function update(Request $request, string $code): JsonResponse
    {
        $archive = Archive::query()->where('code', $code)->firstOrFail();

        if (! ArchivalCompliance::canAccess(Auth::user(), $archive->security_classification, 'dokpus')) {
            ArchiveAuditLog::record($request, 'dokpus', 'AKSES_DITOLAK', 'Archive', $archive->id, $archive->code, 'Percobaan ubah arsip tanpa otorisasi klasifikasi.', $archive->security_classification);

            return response()->json([
                'success' => false,
                'message' => 'Akses ditolak: Anda tidak memiliki otorisasi untuk mengubah arsip ini.',
            ], 403);
        }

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
            'classification_code' => ['nullable', 'string', 'max:40'],
            'broadcast_date' => ['nullable', 'date'],
            'file_format' => ['nullable', 'string', 'max:30'],
            'resolution' => ['nullable', 'string', 'max:60'],
            'copyright_license' => ['nullable', 'string', 'max:180'],
            'responsible_person' => ['nullable', 'string', 'max:120'],
            'security_classification' => ['nullable', Rule::in(array_keys(ArchivalCompliance::SECURITY_CLASSIFICATIONS))],
            'active_retention_years' => ['nullable', 'integer', 'min:0', 'max:100'],
            'inactive_retention_years' => ['nullable', 'integer', 'min:0', 'max:100'],
            'retention_until' => ['nullable', 'date'],
            'final_disposition' => ['nullable', Rule::in(array_keys(ArchivalCompliance::FINAL_DISPOSITIONS))],
        ]);

        $securityClass = $validated['security_classification'] ?? ($archive->security_classification ?: 'biasa');
        if (! ArchivalCompliance::canAccess(Auth::user(), $securityClass, 'dokpus')) {
            return response()->json([
                'success' => false,
                'message' => 'Akses ditolak: Jabatan Anda tidak berwenang menetapkan klasifikasi keamanan tersebut.',
            ], 403);
        }

        $imagePath = $this->resolveImage($request, $archive->img);
        $activeYears = (int) ($validated['active_retention_years'] ?? $archive->active_retention_years ?? 2);
        $inactiveYears = (int) ($validated['inactive_retention_years'] ?? $archive->inactive_retention_years ?? 3);
        $broadcastDate = $validated['broadcast_date'] ?? $archive->broadcast_date?->format('Y-m-d');
        $retentionUntil = $validated['retention_until']
            ?? $archive->retention_until?->format('Y-m-d')
            ?? ArchivalCompliance::computeRetentionUntil($broadcastDate, $activeYears, $inactiveYears);
        $checksum = $this->computeThumbnailChecksum($imagePath) ?? $archive->file_checksum;

        $archive->update([
            'classification_code' => $validated['classification_code'] ?? $archive->classification_code ?? $this->defaultClassificationCode($validated['category']),
            'title' => $validated['title'],
            'desc' => $validated['desc'],
            'category' => $validated['category'],
            'duration' => $validated['duration'],
            'broadcast_date' => $broadcastDate,
            'file_format' => strtoupper((string) ($validated['file_format'] ?? $archive->file_format ?? 'MP4')),
            'resolution' => $validated['resolution'] ?? $archive->resolution ?? '1920 × 1080',
            'copyright_license' => $validated['copyright_license'] ?? $archive->copyright_license ?? 'Hak Cipta LPP TVRI Stasiun Maluku',
            'responsible_person' => $validated['responsible_person'] ?? $archive->responsible_person ?? Auth::user()?->name,
            'security_classification' => $securityClass,
            'active_retention_years' => $activeYears,
            'inactive_retention_years' => $inactiveYears,
            'retention_until' => $retentionUntil,
            'final_disposition' => $validated['final_disposition'] ?? $archive->final_disposition ?? 'dinilai_kembali',
            'file_checksum' => $checksum,
            'checksum_verified_at' => $checksum ? now() : $archive->checksum_verified_at,
            'link' => $validated['link'],
            'badge' => $validated['badge'],
            'badge_color' => $validated['badge_color'],
            'img' => $imagePath,
        ]);

        ArchiveAuditLog::record($request, 'dokpus', 'EDIT_ARSIP', 'Archive', $archive->id, $archive->code, 'Memperbarui metadata arsip "'.$archive->title.'"', $securityClass);

        return response()->json([
            'success' => true,
            'message' => 'Informasi video berhasil diperbarui!',
            'archive' => $archive->fresh()->toFrontendArray(),
        ]);
    }

    public function destroy(Request $request, string $code): JsonResponse
    {
        $archive = Archive::query()->where('code', $code)->firstOrFail();

        if (! ArchivalCompliance::canAccess(Auth::user(), $archive->security_classification, 'dokpus')) {
            ArchiveAuditLog::record($request, 'dokpus', 'AKSES_DITOLAK', 'Archive', $archive->id, $archive->code, 'Percobaan hapus arsip tanpa otorisasi klasifikasi.', $archive->security_classification);

            return response()->json([
                'success' => false,
                'message' => 'Akses ditolak: Anda tidak memiliki otorisasi untuk menghapus arsip ini.',
            ], 403);
        }

        $title = $archive->title;
        $secClass = $archive->security_classification;
        $archiveId = $archive->id;

        $this->deleteLocalImageIfExists($archive->img);
        $archive->delete();

        ArchiveAuditLog::record($request, 'dokpus', 'HAPUS_ARSIP', 'Archive', $archiveId, $code, 'Menghapus arsip "'.$title.'"', $secClass);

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

            return '/storage/'.$storedPath;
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
            $code = $prefix.str_pad((string) random_int(0, 999), 3, '0', STR_PAD_LEFT);
        } while (Archive::query()->where('code', $code)->exists());

        return $code;
    }

    private function computeThumbnailChecksum(string $img): ?string
    {
        if (str_starts_with($img, '/storage/thumbnails/')) {
            $relativePath = ltrim(substr($img, strlen('/storage/')), '/');

            return ArchivalCompliance::computeChecksum('public', $relativePath);
        }

        return null;
    }

    private function defaultClassificationCode(string $category): string
    {
        return match ($category) {
            'Program' => 'PR.01.01',
            'Berita' => 'BR.01.01',
            'KMB' => 'KMB.01.01',
            'Promo' => 'PM.01.01',
            default => 'AV.01.01',
        };
    }
}
