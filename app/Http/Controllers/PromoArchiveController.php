<?php

namespace App\Http\Controllers;

use App\Models\ArchiveAuditLog;
use App\Models\PromoActivityLog;
use App\Models\PromoArchive;
use App\Models\PromoCategory;
use App\Models\PromoFolder;
use App\Models\PromoLoan;
use App\Models\User;
use App\Support\ArchivalCompliance;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PromoArchiveController extends Controller
{
    public function index(): View
    {
        $isAuthenticated = Auth::check();
        $payload = $isAuthenticated ? $this->buildPayload(Auth::user()) : $this->emptyPayload();

        return view('promo.index', [
            'isAuthenticated' => $isAuthenticated,
            'initialData' => $payload,
            'promoRoles' => User::PROMO_ROLES,
            'mediaTypes' => PromoArchive::MEDIA_TYPES,
            'sectionsList' => PromoArchive::SECTIONS,
            'channelsList' => PromoArchive::CHANNELS,
            'statusesList' => PromoArchive::STATUSES,
            'securityClassifications' => ArchivalCompliance::SECURITY_CLASSIFICATIONS,
            'finalDispositions' => ArchivalCompliance::FINAL_DISPOSITIONS,
        ]);
    }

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

        $this->logActivity($request, 'LOGIN_PROMO', 'User', $user->username, 'Masuk ke Promo Digital Archive sebagai '.$user->role_label);

        return response()->json([
            'success' => true,
            'message' => 'Selamat datang, '.$user->name.' ('.$user->role_label.').',
            'csrf_token' => csrf_token(),
            'data' => $this->buildPayload($user),
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        if (Auth::check()) {
            $this->logActivity($request, 'LOGOUT_PROMO', 'User', Auth::user()->username, 'Keluar dari Promo Digital Archive.');
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->json([
            'success' => true,
            'message' => 'Anda telah keluar dari Promo Digital Archive.',
            'csrf_token' => csrf_token(),
        ]);
    }

    public function bootstrap(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $this->buildPayload(Auth::user()),
        ]);
    }

    public function streamPrivateMedia(Request $request, PromoArchive $promoArchive): BinaryFileResponse|JsonResponse
    {
        $user = Auth::user();
        $secClass = $promoArchive->security_classification ?: 'biasa';

        if (! ArchivalCompliance::canAccess($user, $secClass, 'promo')) {
            $this->logActivity($request, 'AKSES_DITOLAK_PROMO', 'PromoArchive', $promoArchive->archive_number, 'Percobaan akses media promo ditolak (klasifikasi: '.$secClass.').');
            ArchiveAuditLog::record($request, 'promo', 'AKSES_DITOLAK', 'PromoArchive', $promoArchive->id, $promoArchive->archive_number, 'Akses media privat promo ditolak.', $secClass);

            return $this->forbiddenResponse('Akses ditolak: Arsip Promo berklasifikasi '.(ArchivalCompliance::SECURITY_CLASSIFICATIONS[$secClass] ?? $secClass).' memerlukan otorisasi khusus.');
        }

        if (! $promoArchive->media_path || ! Storage::disk('local')->exists($promoArchive->media_path)) {
            return response()->json(['success' => false, 'message' => 'File media tidak ditemukan di penyimpanan privat.'], 404);
        }

        $action = $request->boolean('download') ? 'UNDUH_MEDIA_PROMO' : 'LIHAT_MEDIA_PROMO';
        $this->logActivity($request, $action, 'PromoArchive', $promoArchive->archive_number, ($request->boolean('download') ? 'Mengunduh' : 'Mengakses/memutar').' media promo "'.$promoArchive->title.'"');
        ArchiveAuditLog::record($request, 'promo', $action, 'PromoArchive', $promoArchive->id, $promoArchive->archive_number, 'Akses media privat promo "'.$promoArchive->title.'"', $secClass);

        $fullPath = Storage::disk('local')->path($promoArchive->media_path);
        $disposition = $request->boolean('download') ? 'attachment' : 'inline';

        return response()->file($fullPath, [
            'Content-Type' => $promoArchive->mime_type ?: 'application/octet-stream',
            'Content-Disposition' => $disposition.'; filename="'.($promoArchive->original_filename ?: basename($fullPath)).'"',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function verifyArchiveIntegrity(Request $request, PromoArchive $promoArchive): JsonResponse
    {
        $user = Auth::user();
        $secClass = $promoArchive->security_classification ?: 'biasa';

        if (! ArchivalCompliance::canAccess($user, $secClass, 'promo')) {
            return $this->forbiddenResponse('Akses ditolak untuk memverifikasi integritas arsip promo ini.');
        }

        $verification = ArchivalCompliance::verifyIntegrity('local', $promoArchive->media_path, $promoArchive->file_checksum);

        if ($verification['status'] === 'generated' && $verification['actual']) {
            $promoArchive->update([
                'file_checksum' => $verification['actual'],
                'checksum_verified_at' => now(),
            ]);
        } elseif ($verification['matched']) {
            $promoArchive->update(['checksum_verified_at' => now()]);
        }

        $this->logActivity($request, 'VERIFIKASI_CHECKSUM_PROMO', 'PromoArchive', $promoArchive->archive_number, 'Verifikasi integritas SHA-256: '.$verification['label']);
        ArchiveAuditLog::record($request, 'promo', 'VERIFIKASI_CHECKSUM', 'PromoArchive', $promoArchive->id, $promoArchive->archive_number, $verification['label'], $secClass);

        $itemLogs = PromoActivityLog::query()
            ->where('target_label', $promoArchive->archive_number)
            ->latest('id')
            ->take(15)
            ->get()
            ->map
            ->toFrontendArray()
            ->values();

        return response()->json([
            'success' => true,
            'verification' => $verification,
            'archive' => $promoArchive->fresh()->load(['category', 'folder'])->toFrontendArray(),
            'audit_logs' => $itemLogs,
        ]);
    }

    public function storeArchive(Request $request): JsonResponse
    {
        $user = Auth::user();
        if (! $user->canPromoAction('upload_archive')) {
            return $this->forbiddenResponse('Jabatan Anda tidak diizinkan mengunggah arsip promo.');
        }

        $validated = $request->validate([
            'archive_number' => ['nullable', 'string', 'max:60', 'unique:promo_archives,archive_number'],
            'title' => ['required', 'string', 'max:255'],
            'promo_category_id' => ['nullable', 'exists:promo_categories,id'],
            'promo_folder_id' => ['nullable', 'exists:promo_folders,id'],
            'media_type' => ['required', Rule::in(array_keys(PromoArchive::MEDIA_TYPES))],
            'archive_section' => ['required', Rule::in(array_keys(PromoArchive::SECTIONS))],
            'campaign_name' => ['nullable', 'string', 'max:180'],
            'distribution_channel' => ['nullable', 'string', 'max:120'],
            'production_date' => ['nullable', 'date'],
            'broadcast_start_date' => ['nullable', 'date'],
            'broadcast_end_date' => ['nullable', 'date'],
            'creative_team' => ['nullable', 'string', 'max:120'],
            'producer_name' => ['required', 'string', 'max:120'],
            'cameraman_name' => ['nullable', 'string', 'max:120'],
            'editor_name' => ['nullable', 'string', 'max:120'],
            'designer_name' => ['nullable', 'string', 'max:120'],
            'production_location' => ['nullable', 'string', 'max:180'],
            'client_partner' => ['nullable', 'string', 'max:180'],
            'media_duration' => ['nullable', 'string', 'max:30'],
            'file_format' => ['nullable', 'string', 'max:30'],
            'file_size_input' => ['nullable', 'string', 'max:50'],
            'resolution' => ['nullable', 'string', 'max:60'],
            'description' => ['required', 'string', 'max:4000'],
            'keywords' => ['nullable', 'string', 'max:1000'],
            'status' => ['nullable', Rule::in(array_keys(PromoArchive::STATUSES))],
            'classification_code' => ['nullable', 'string', 'max:40'],
            'copyright_license' => ['nullable', 'string', 'max:180'],
            'responsible_person' => ['nullable', 'string', 'max:120'],
            'security_classification' => ['nullable', Rule::in(array_keys(ArchivalCompliance::SECURITY_CLASSIFICATIONS))],
            'active_retention_years' => ['nullable', 'integer', 'min:0', 'max:100'],
            'inactive_retention_years' => ['nullable', 'integer', 'min:0', 'max:100'],
            'retention_until' => ['nullable', 'date'],
            'final_disposition' => ['nullable', Rule::in(array_keys(ArchivalCompliance::FINAL_DISPOSITIONS))],
            'notes' => ['nullable', 'string', 'max:2000'],
            'thumbnail_url' => ['nullable', 'string', 'max:2048'],
            'external_media_url' => ['nullable', 'url', 'max:2048'],
            'google_drive_url' => ['nullable', 'url', 'max:2048'],
            'media_file' => ['nullable', 'file', 'max:102400'],
            'thumbnail_file' => ['nullable', 'image', 'max:4096'],
        ]);

        if ($user->promo_role === 'desainer_grafis' && ! in_array($validated['media_type'], ['desain', 'foto', 'dokumen'], true)) {
            return $this->forbiddenResponse('Jabatan Desainer Grafis hanya diperbolehkan mengunggah Desain Grafis, Foto, dan Dokumen.');
        }

        if ($user->promo_role === 'kamerawan_promo' && ! in_array($validated['media_type'], ['video', 'foto'], true)) {
            return $this->forbiddenResponse('Jabatan Kamerawan Promo hanya diperbolehkan mengunggah Video dan Foto promosi.');
        }

        $securityClass = $validated['security_classification'] ?? 'biasa';
        if (! ArchivalCompliance::canAccess($user, $securityClass, 'promo')) {
            return $this->forbiddenResponse('Jabatan Anda tidak berwenang mengunggah arsip promo berklasifikasi '.(ArchivalCompliance::SECURITY_CLASSIFICATIONS[$securityClass] ?? $securityClass).'.');
        }

        $mediaPath = null;
        $fileSize = 0;
        $origName = null;
        $mimeType = null;
        $fileChecksum = null;
        $fileFormat = strtoupper(! empty($validated['file_format']) ? $validated['file_format'] : match ($validated['media_type']) {
            'video' => 'MP4',
            'audio' => 'MP3',
            'foto' => 'JPG',
            'desain' => 'PNG',
            default => 'PDF',
        });

        if ($request->hasFile('media_file')) {
            $file = $request->file('media_file');
            $targetCat = ! empty($validated['promo_category_id']) ? PromoCategory::find($validated['promo_category_id']) : null;
            $targetDir = $targetCat ? 'promo-archives/'.$targetCat->slug : 'promo-archives/'.date('Y/m');
            $mediaPath = $file->store($targetDir, 'local');
            $fileSize = $file->getSize() ?: 0;
            $origName = $file->getClientOriginalName();
            $mimeType = $file->getMimeType();
            $fileChecksum = ArchivalCompliance::computeChecksum('local', $mediaPath);
            $ext = strtoupper($file->getClientOriginalExtension());
            if ($ext !== '') {
                $fileFormat = $ext;
            }
        }

        $thumbnailUrl = $validated['thumbnail_url'] ?? null;
        if ($request->hasFile('thumbnail_file')) {
            $thumbStored = $request->file('thumbnail_file')->store('promo-thumbnails', 'public');
            $thumbnailUrl = '/storage/'.$thumbStored;
        }

        if ($fileSize === 0 && ! empty($validated['file_size_input'])) {
            $fileSize = $this->parseFileSizeToBytes($validated['file_size_input']);
        }

        $archiveNumber = ! empty($validated['archive_number'])
            ? trim($validated['archive_number'])
            : $this->generateArchiveNumber($validated['archive_section']);
        $prodDate = $validated['production_date'] ?? now()->format('Y-m-d');
        $activeYears = (int) ($validated['active_retention_years'] ?? 1);
        $inactiveYears = (int) ($validated['inactive_retention_years'] ?? 2);
        $retentionUntil = $validated['retention_until'] ?? ArchivalCompliance::computeRetentionUntil(
            $validated['broadcast_start_date'] ?? $prodDate,
            $activeYears,
            $inactiveYears,
        );

        $folderId = $validated['promo_folder_id'] ?? null;
        if (! $folderId && ! empty($validated['promo_category_id'])) {
            $folderId = $this->findOrCreatePromoFolderForCategory((int) $validated['promo_category_id']);
        }

        $archive = PromoArchive::create([
            'archive_number' => $archiveNumber,
            'classification_code' => ! empty($validated['classification_code']) ? trim($validated['classification_code']) : 'PM.01.01',
            'title' => $validated['title'],
            'promo_category_id' => $validated['promo_category_id'] ?? null,
            'promo_folder_id' => $folderId,
            'media_type' => $validated['media_type'],
            'archive_section' => $validated['archive_section'],
            'campaign_name' => ! empty($validated['campaign_name']) ? $validated['campaign_name'] : 'Kampanye Reguler TVRI Maluku',
            'distribution_channel' => ! empty($validated['distribution_channel']) ? $validated['distribution_channel'] : 'TVRI Maluku',
            'production_date' => $prodDate,
            'broadcast_start_date' => $validated['broadcast_start_date'] ?? null,
            'broadcast_end_date' => $validated['broadcast_end_date'] ?? null,
            'creative_team' => ! empty($validated['creative_team']) ? $validated['creative_team'] : 'Tim Kreatif Promo',
            'producer_name' => $validated['producer_name'],
            'cameraman_name' => $validated['cameraman_name'] ?? null,
            'editor_name' => $validated['editor_name'] ?? null,
            'designer_name' => $validated['designer_name'] ?? null,
            'production_location' => $validated['production_location'] ?? null,
            'client_partner' => $validated['client_partner'] ?? null,
            'media_duration' => $validated['media_duration'] ?? (in_array($validated['media_type'], ['foto', 'desain', 'dokumen'], true) ? '-' : '00:30'),
            'file_format' => $fileFormat,
            'file_size' => $fileSize,
            'resolution' => ! empty($validated['resolution']) ? $validated['resolution'] : '1920 × 1080',
            'copyright_license' => ! empty($validated['copyright_license']) ? $validated['copyright_license'] : 'Hak Cipta LPP TVRI Stasiun Maluku',
            'responsible_person' => ! empty($validated['responsible_person']) ? $validated['responsible_person'] : $validated['producer_name'],
            'description' => $validated['description'],
            'keywords' => $validated['keywords'] ?? null,
            'status' => $validated['status'] ?? 'tayang_aktif',
            'security_classification' => $securityClass,
            'active_retention_years' => $activeYears,
            'inactive_retention_years' => $inactiveYears,
            'retention_until' => $retentionUntil,
            'final_disposition' => $validated['final_disposition'] ?? 'musnah',
            'notes' => $validated['notes'] ?? null,
            'thumbnail_url' => $thumbnailUrl,
            'media_path' => $mediaPath,
            'external_media_url' => $validated['external_media_url'] ?? null,
            'google_drive_url' => $validated['google_drive_url'] ?? null,
            'original_filename' => $origName,
            'mime_type' => $mimeType,
            'file_checksum' => $fileChecksum,
            'checksum_verified_at' => $fileChecksum ? now() : null,
            'uploaded_by' => $user->id,
        ]);

        $this->logActivity($request, 'UPLOAD_PROMO', 'PromoArchive', $archive->archive_number, 'Mengunggah materi promosi "'.$archive->title.'"');

        return response()->json([
            'success' => true,
            'message' => 'Arsip Promo '.$archive->archive_number.' berhasil disimpan.',
            'data' => $this->buildPayload($user),
        ], 201);
    }

    public function updateArchive(Request $request, PromoArchive $promoArchive): JsonResponse
    {
        $user = Auth::user();
        if (! $user->canPromoAction('upload_archive')) {
            return $this->forbiddenResponse('Jabatan Anda tidak diizinkan mengubah metadata promo.');
        }

        $validated = $request->validate([
            'archive_number' => ['nullable', 'string', 'max:60', Rule::unique('promo_archives', 'archive_number')->ignore($promoArchive->id)],
            'title' => ['required', 'string', 'max:255'],
            'promo_category_id' => ['nullable', 'exists:promo_categories,id'],
            'media_type' => ['required', Rule::in(array_keys(PromoArchive::MEDIA_TYPES))],
            'archive_section' => ['required', Rule::in(array_keys(PromoArchive::SECTIONS))],
            'campaign_name' => ['nullable', 'string', 'max:180'],
            'distribution_channel' => ['nullable', 'string', 'max:120'],
            'production_date' => ['nullable', 'date'],
            'broadcast_start_date' => ['nullable', 'date'],
            'broadcast_end_date' => ['nullable', 'date'],
            'creative_team' => ['nullable', 'string', 'max:120'],
            'producer_name' => ['required', 'string', 'max:120'],
            'cameraman_name' => ['nullable', 'string', 'max:120'],
            'editor_name' => ['nullable', 'string', 'max:120'],
            'designer_name' => ['nullable', 'string', 'max:120'],
            'production_location' => ['nullable', 'string', 'max:180'],
            'media_duration' => ['nullable', 'string', 'max:30'],
            'file_format' => ['nullable', 'string', 'max:30'],
            'file_size_input' => ['nullable', 'string', 'max:50'],
            'resolution' => ['nullable', 'string', 'max:60'],
            'description' => ['required', 'string', 'max:4000'],
            'keywords' => ['nullable', 'string', 'max:1000'],
            'status' => ['nullable', Rule::in(array_keys(PromoArchive::STATUSES))],
            'classification_code' => ['nullable', 'string', 'max:40'],
            'copyright_license' => ['nullable', 'string', 'max:180'],
            'responsible_person' => ['nullable', 'string', 'max:120'],
            'security_classification' => ['nullable', Rule::in(array_keys(ArchivalCompliance::SECURITY_CLASSIFICATIONS))],
            'active_retention_years' => ['nullable', 'integer', 'min:0', 'max:100'],
            'inactive_retention_years' => ['nullable', 'integer', 'min:0', 'max:100'],
            'retention_until' => ['nullable', 'date'],
            'final_disposition' => ['nullable', Rule::in(array_keys(ArchivalCompliance::FINAL_DISPOSITIONS))],
            'notes' => ['nullable', 'string', 'max:2000'],
            'external_media_url' => ['nullable', 'url', 'max:2048'],
            'google_drive_url' => ['nullable', 'url', 'max:2048'],
        ]);

        $securityClass = $validated['security_classification'] ?? ($promoArchive->security_classification ?: 'biasa');
        if (! ArchivalCompliance::canAccess($user, $securityClass, 'promo')) {
            return $this->forbiddenResponse('Jabatan Anda tidak berwenang menetapkan klasifikasi keamanan tersebut.');
        }

        $fileSize = $promoArchive->file_size;
        if (! empty($validated['file_size_input'])) {
            $parsed = $this->parseFileSizeToBytes($validated['file_size_input']);
            if ($parsed > 0) {
                $fileSize = $parsed;
            }
        }

        $activeYears = (int) ($validated['active_retention_years'] ?? $promoArchive->active_retention_years ?? 1);
        $inactiveYears = (int) ($validated['inactive_retention_years'] ?? $promoArchive->inactive_retention_years ?? 2);
        $refDate = $validated['broadcast_start_date'] ?? $validated['production_date'] ?? $promoArchive->production_date?->format('Y-m-d');
        $retentionUntil = $validated['retention_until']
            ?? $promoArchive->retention_until?->format('Y-m-d')
            ?? ArchivalCompliance::computeRetentionUntil($refDate, $activeYears, $inactiveYears);

        $promoArchive->update([
            'archive_number' => ! empty($validated['archive_number']) ? trim($validated['archive_number']) : $promoArchive->archive_number,
            'classification_code' => ! empty($validated['classification_code']) ? trim($validated['classification_code']) : ($promoArchive->classification_code ?: 'PM.01.01'),
            'title' => $validated['title'],
            'promo_category_id' => $validated['promo_category_id'] ?? $promoArchive->promo_category_id,
            'media_type' => $validated['media_type'],
            'archive_section' => $validated['archive_section'],
            'campaign_name' => ! empty($validated['campaign_name']) ? $validated['campaign_name'] : $promoArchive->campaign_name,
            'distribution_channel' => ! empty($validated['distribution_channel']) ? $validated['distribution_channel'] : $promoArchive->distribution_channel,
            'production_date' => $validated['production_date'] ?? $promoArchive->production_date,
            'broadcast_start_date' => $validated['broadcast_start_date'] ?? null,
            'broadcast_end_date' => $validated['broadcast_end_date'] ?? null,
            'creative_team' => ! empty($validated['creative_team']) ? $validated['creative_team'] : $promoArchive->creative_team,
            'producer_name' => $validated['producer_name'],
            'cameraman_name' => $validated['cameraman_name'] ?? null,
            'editor_name' => $validated['editor_name'] ?? null,
            'designer_name' => $validated['designer_name'] ?? null,
            'production_location' => $validated['production_location'] ?? null,
            'media_duration' => $validated['media_duration'] ?? $promoArchive->media_duration,
            'file_format' => ! empty($validated['file_format']) ? strtoupper($validated['file_format']) : $promoArchive->file_format,
            'file_size' => $fileSize,
            'resolution' => ! empty($validated['resolution']) ? $validated['resolution'] : '1920 × 1080',
            'copyright_license' => ! empty($validated['copyright_license']) ? $validated['copyright_license'] : ($promoArchive->copyright_license ?: 'Hak Cipta LPP TVRI Stasiun Maluku'),
            'responsible_person' => ! empty($validated['responsible_person']) ? $validated['responsible_person'] : ($promoArchive->responsible_person ?: $validated['producer_name']),
            'description' => $validated['description'],
            'keywords' => $validated['keywords'] ?? null,
            'status' => $validated['status'] ?? $promoArchive->status,
            'security_classification' => $securityClass,
            'active_retention_years' => $activeYears,
            'inactive_retention_years' => $inactiveYears,
            'retention_until' => $retentionUntil,
            'final_disposition' => $validated['final_disposition'] ?? $promoArchive->final_disposition ?? 'musnah',
            'notes' => $validated['notes'] ?? null,
            'external_media_url' => $validated['external_media_url'] ?? $promoArchive->external_media_url,
            'google_drive_url' => $validated['google_drive_url'] ?? null,
        ]);

        $this->logActivity($request, 'EDIT_METADATA_PROMO', 'PromoArchive', $promoArchive->archive_number, 'Memperbarui metadata materi promosi "'.$promoArchive->title.'"');

        return response()->json([
            'success' => true,
            'message' => 'Metadata '.$promoArchive->archive_number.' berhasil diperbarui.',
            'data' => $this->buildPayload($user),
        ]);
    }

    public function destroyArchive(Request $request, PromoArchive $promoArchive): JsonResponse
    {
        $user = Auth::user();
        if (! $user->canPromoAction('delete_archive') && $promoArchive->uploaded_by !== $user->id) {
            return $this->forbiddenResponse('Anda tidak memiliki izin menghapus arsip promo ini.');
        }

        $num = $promoArchive->archive_number;
        $title = $promoArchive->title;
        if ($promoArchive->media_path && Storage::disk('local')->exists($promoArchive->media_path)) {
            Storage::disk('local')->delete($promoArchive->media_path);
        }

        if ($promoArchive->thumbnail_url && str_starts_with($promoArchive->thumbnail_url, '/storage/promo-thumbnails/')) {
            Storage::disk('public')->delete(ltrim(substr($promoArchive->thumbnail_url, strlen('/storage/')), '/'));
        }

        $promoArchive->delete();

        $this->logActivity($request, 'HAPUS_PROMO', 'PromoArchive', $num, 'Menghapus arsip promo "'.$title.'"');

        return response()->json([
            'success' => true,
            'message' => 'Arsip Promo '.$num.' berhasil dihapus.',
            'data' => $this->buildPayload($user),
        ]);
    }

    public function storeCategory(Request $request): JsonResponse
    {
        $user = Auth::user();
        if (! $user->canPromoAction('manage_categories')) {
            return $this->forbiddenResponse('Anda tidak memiliki izin mengelola paket / kategori promo.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120', 'unique:promo_categories,name'],
            'color' => ['nullable', 'string', 'max:20'],
            'description' => ['nullable', 'string', 'max:500'],
        ], [
            'name.unique' => 'Nama paket promo tersebut sudah terdaftar.',
        ]);

        $baseSlug = Str::slug($validated['name']) ?: 'paket-promo';
        $slug = $baseSlug;
        $idx = 2;
        while (PromoCategory::where('slug', $slug)->exists()) {
            $slug = $baseSlug.'-'.$idx;
            $idx++;
        }

        $cat = PromoCategory::create([
            'name' => trim($validated['name']),
            'slug' => $slug,
            'color' => ! empty($validated['color']) ? $validated['color'] : '#0b3b75',
            'description' => $validated['description'] ?? null,
        ]);

        Storage::disk('local')->makeDirectory('promo-archives/'.$cat->slug);
        $this->findOrCreatePromoFolderForCategory($cat->id);

        $this->logActivity($request, 'TAMBAH_PAKET_PROMO', 'PromoCategory', $cat->name, 'Menambahkan paket promo & folder "/Arsip Promo/'.$cat->name.'"');

        return response()->json([
            'success' => true,
            'message' => 'Paket Promo "'.$cat->name.'" berhasil ditambahkan & folder otomatis tersinkron ke Arsip Produksi Promo dan Bukti Tayang.',
            'data' => $this->buildPayload($user),
        ], 201);
    }

    public function destroyCategory(Request $request, PromoCategory $promoCategory): JsonResponse
    {
        $user = Auth::user();
        if (! $user->canPromoAction('manage_categories')) {
            return $this->forbiddenResponse('Anda tidak memiliki izin menghapus kategori promo.');
        }

        $name = $promoCategory->name;
        $promoCategory->delete();
        $this->logActivity($request, 'HAPUS_KATEGORI_PROMO', 'PromoCategory', $name, 'Menghapus kategori promo.');

        return response()->json([
            'success' => true,
            'message' => 'Kategori "'.$name.'" berhasil dihapus.',
            'data' => $this->buildPayload($user),
        ]);
    }

    public function storeFolder(Request $request): JsonResponse
    {
        $user = Auth::user();
        if (! $user->canPromoAction('manage_folders')) {
            return $this->forbiddenResponse('Anda tidak memiliki izin membuat folder arsip promo.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        $path = '/promo/'.date('Y').'/'.Str::slug($validated['name']);
        if (PromoFolder::where('path', $path)->exists()) {
            $path .= '-'.random_int(10, 99);
        }

        $folder = PromoFolder::create([
            'name' => $validated['name'],
            'path' => $path,
            'description' => $validated['description'] ?? null,
            'created_by' => $user->id,
        ]);

        $this->logActivity($request, 'BUAT_FOLDER_PROMO', 'PromoFolder', $folder->path, 'Membuat folder promo "'.$folder->name.'"');

        return response()->json([
            'success' => true,
            'message' => 'Folder "'.$folder->name.'" berhasil dibuat.',
            'data' => $this->buildPayload($user),
        ], 201);
    }

    public function storeLoan(Request $request): JsonResponse
    {
        $user = Auth::user();
        if (! $user->canPromoAction('manage_loans')) {
            return $this->forbiddenResponse('Anda tidak memiliki izin mencatat pengambilan video / peminjaman arsip promo.');
        }

        $validated = $request->validate([
            'promo_archive_id' => ['nullable', 'exists:promo_archives,id'],
            'archive_title' => ['required_without:promo_archive_id', 'nullable', 'string', 'max:255'],
            'borrower_name' => ['required', 'string', 'max:120'],
            'borrower_unit' => ['required', 'string', 'max:120'],
            'purpose' => ['required', 'string', 'max:500'],
            'borrowed_at' => ['required', 'date'],
            'due_date' => ['required', 'date', 'after_or_equal:borrowed_at'],
        ]);

        $archive = $this->resolveLoanArchive($validated, $user);
        $code = sprintf('PPR-%s-%03d', date('Y'), PromoLoan::query()->count() + 1);
        while (PromoLoan::where('loan_code', $code)->exists()) {
            $code = sprintf('PPR-%s-%03d', date('Y'), random_int(100, 999));
        }

        $loan = PromoLoan::create([
            'loan_code' => $code,
            'promo_archive_id' => $archive->id,
            'borrower_name' => $validated['borrower_name'],
            'borrower_unit' => $validated['borrower_unit'],
            'purpose' => $validated['purpose'],
            'borrowed_at' => $validated['borrowed_at'],
            'due_date' => $validated['due_date'],
            'status' => 'dipinjam',
            'handled_by' => $user->id,
        ]);

        $archive->update(['status' => 'dipinjam']);
        $this->logActivity($request, 'PEMINJAMAN_PROMO', 'PromoLoan', $loan->loan_code, 'Pengambilan video '.$archive->archive_number.' oleh '.$loan->borrower_name);

        return response()->json([
            'success' => true,
            'message' => 'Pengambilan video '.$loan->loan_code.' berhasil dicatat.',
            'data' => $this->buildPayload($user),
        ], 201);
    }

    private function resolveLoanArchive(array $validated, User $user): PromoArchive
    {
        if (! empty($validated['promo_archive_id'])) {
            return PromoArchive::findOrFail($validated['promo_archive_id']);
        }

        $rawTitle = trim((string) ($validated['archive_title'] ?? ''));

        if (preg_match('/^\[([^\]]+)\]\s*(.*)$/', $rawTitle, $m)) {
            $byCode = PromoArchive::where('archive_number', trim($m[1]))->first();
            if ($byCode) {
                return $byCode;
            }
            $rawTitle = trim($m[2]) !== '' ? trim($m[2]) : $rawTitle;
        }

        $existing = PromoArchive::whereRaw('LOWER(title) = ?', [mb_strtolower($rawTitle)])->first();
        if ($existing) {
            return $existing;
        }

        $borrowedAt = $validated['borrowed_at'] ?? now()->format('Y-m-d');

        return PromoArchive::create([
            'archive_number' => $this->generateArchiveNumber('produksi'),
            'classification_code' => 'PM.01.01',
            'title' => $rawTitle,
            'media_type' => 'video',
            'archive_section' => 'produksi',
            'campaign_name' => $rawTitle,
            'distribution_channel' => 'TV On-Air',
            'production_date' => $borrowedAt,
            'creative_team' => 'Tim Kreatif Promo',
            'producer_name' => $user->name ?: 'Tim Promo TVRI Maluku',
            'file_format' => 'MP4',
            'file_size' => 0,
            'resolution' => '1920 × 1080',
            'copyright_license' => 'Hak Cipta LPP TVRI Stasiun Maluku',
            'responsible_person' => $user->name ?: 'Tim Promo TVRI Maluku',
            'description' => 'Dicatat melalui pengambilan video oleh '.$validated['borrower_name'].' ('.$validated['borrower_unit'].').',
            'status' => 'dipinjam',
            'security_classification' => 'biasa',
            'active_retention_years' => 1,
            'inactive_retention_years' => 2,
            'retention_until' => ArchivalCompliance::computeRetentionUntil($borrowedAt, 1, 2),
            'final_disposition' => 'musnah',
            'uploaded_by' => $user->id,
        ]);
    }

    public function returnLoan(Request $request, PromoLoan $promoLoan): JsonResponse
    {
        $user = Auth::user();
        if (! $user->canPromoAction('manage_loans')) {
            return $this->forbiddenResponse('Anda tidak memiliki izin mencatat pengembalian arsip promo.');
        }

        $validated = $request->validate([
            'returned_at' => ['required', 'date'],
            'return_condition' => ['required', 'string', 'max:120'],
            'return_notes' => ['nullable', 'string', 'max:500'],
        ]);

        $promoLoan->update([
            'returned_at' => $validated['returned_at'],
            'return_condition' => $validated['return_condition'],
            'return_notes' => $validated['return_notes'] ?? null,
            'status' => 'dikembalikan',
            'handled_by' => $user->id,
        ]);

        $promoLoan->archive?->update(['status' => 'tersedia']);
        $this->logActivity($request, 'PENGEMBALIAN_PROMO', 'PromoLoan', $promoLoan->loan_code, 'Pengembalian arsip promo - Kondisi: '.$validated['return_condition']);

        return response()->json([
            'success' => true,
            'message' => 'Pengembalian '.$promoLoan->loan_code.' berhasil dicatat.',
            'data' => $this->buildPayload($user),
        ]);
    }

    public function storeUser(Request $request): JsonResponse
    {
        $admin = Auth::user();
        if (! $admin->canPromoAction('manage_users')) {
            return $this->forbiddenResponse('Hanya Super Admin yang dapat mengelola pengguna Bidang Promo.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'username' => ['required', 'string', 'max:60', 'unique:users,username'],
            'email' => ['required', 'email', 'max:180', 'unique:users,email'],
            'role' => ['required', Rule::in(array_keys(User::PROMO_ROLES))],
            'password' => ['required', 'string', 'min:6'],
        ]);

        $newUser = User::create([
            'name' => $validated['name'],
            'username' => $validated['username'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'jabatan' => User::PROMO_ROLES[$validated['role']],
            'password' => Hash::make($validated['password']),
            'email_verified_at' => now(),
        ]);

        $this->logActivity($request, 'TAMBAH_USER_PROMO', 'User', $newUser->username, 'Menambah pengguna Promo '.$newUser->name);

        return response()->json([
            'success' => true,
            'message' => 'Pengguna Promo '.$newUser->name.' berhasil ditambahkan.',
            'data' => $this->buildPayload($admin),
        ], 201);
    }

    public function exportPdfReport(Request $request): View
    {
        $mediaFilter = $request->query('media_type', 'all');
        $sectionFilter = $request->query('section', 'all');
        $allowedSec = ArchivalCompliance::allowedClassifications(Auth::user(), 'promo');

        $query = PromoArchive::query()->with(['category', 'folder'])->whereIn('security_classification', $allowedSec)->latest('id');
        if ($mediaFilter !== 'all' && array_key_exists($mediaFilter, PromoArchive::MEDIA_TYPES)) {
            $query->where('media_type', $mediaFilter);
        }
        if ($sectionFilter !== 'all' && array_key_exists($sectionFilter, PromoArchive::SECTIONS)) {
            $query->where('archive_section', $sectionFilter);
        }

        return view('promo.report-pdf', [
            'generatedAt' => now()->format('d F Y, H:i').' WIT',
            'generatedBy' => Auth::user()?->name ?? 'Admin TVRI Maluku',
            'generatedRole' => Auth::user()?->role_label ?? 'Super Admin',
            'mediaFilter' => $mediaFilter,
            'sectionFilter' => $sectionFilter,
            'analytics' => $this->buildAnalytics($allowedSec),
            'archives' => $query->get(),
            'loans' => PromoLoan::query()->with('archive')->latest('id')->get(),
        ]);
    }

    public function exportBackup(Request $request): StreamedResponse|JsonResponse
    {
        $user = Auth::user();
        if (! $user->canPromoAction('backup_data')) {
            return $this->forbiddenResponse('Hanya Super Admin, Kepala Bidang Promo, atau Petugas Dokumentasi yang dapat mengunduh backup.');
        }

        $this->logActivity($request, 'BACKUP_PROMO', 'System', 'promo-backup.json', 'Mengunduh snapshot backup arsip Bidang Promo.');

        $snapshot = [
            'system' => 'ARSIP AUDIO VISUAL BIDANG PROMO TVRI MALUKU',
            'exported_at' => now()->toIso8601String(),
            'exported_by' => $user->name.' ('.$user->role_label.')',
            'categories' => PromoCategory::all(),
            'folders' => PromoFolder::all(),
            'archives' => PromoArchive::all(),
            'loans' => PromoLoan::all(),
            'activity_logs' => PromoActivityLog::latest('id')->take(200)->get(),
        ];

        return response()->streamDownload(function () use ($snapshot) {
            echo json_encode($snapshot, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        }, 'backup-arsip-promo-tvri-maluku-'.now()->format('Ymd-His').'.json', [
            'Content-Type' => 'application/json',
        ]);
    }

    private function buildPayload(User $user): array
    {
        $allowedSec = ArchivalCompliance::allowedClassifications($user, 'promo');
        $archives = PromoArchive::query()->with(['category', 'folder'])->whereIn('security_classification', $allowedSec)->latest('id')->get()->map->toFrontendArray()->values();
        $categories = PromoCategory::query()->withCount('archives')->orderBy('name')->get()->map->toFrontendArray()->values();
        $folders = PromoFolder::query()->withCount('archives')->orderBy('path')->get()->map->toFrontendArray()->values();
        $loans = PromoLoan::query()->with('archive')->latest('id')->get()->map->toFrontendArray()->values();
        $logs = PromoActivityLog::query()->latest('id')->take(50)->get()->map->toFrontendArray()->values();

        $users = $user->canPromoAction('manage_users')
            ? User::query()->whereIn('role', array_keys(User::PROMO_ROLES))->orderBy('id')->get()->map(fn (User $u) => [
                'id' => $u->id,
                'name' => $u->name,
                'username' => $u->username,
                'email' => $u->email,
                'role' => $u->promo_role,
                'role_label' => $u->role_label,
            ])->values()
            : collect();

        return [
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'username' => $user->username,
                'role' => $user->promo_role,
                'role_label' => $user->role_label,
                'permissions' => $user->promoPermissions(),
                'allowed_classifications' => $allowedSec,
            ],
            'archives' => $archives,
            'categories' => $categories,
            'folders' => $folders,
            'loans' => $loans,
            'logs' => $logs,
            'users' => $users,
            'analytics' => $this->buildAnalytics($allowedSec),
        ];
    }

    private function emptyPayload(): array
    {
        return [
            'user' => null,
            'archives' => [],
            'categories' => [],
            'folders' => [],
            'loans' => [],
            'logs' => [],
            'users' => [],
            'analytics' => [
                'total_video' => 0,
                'total_audio' => 0,
                'total_foto' => 0,
                'total_desain' => 0,
                'total_produksi' => 0,
                'total_kampanye' => 0,
                'recent_added' => 0,
                'total_storage_bytes' => 0,
                'active_loans' => 0,
                'growth_series' => ['labels' => [], 'data' => []],
                'material_stats' => [],
                'creative_team_stats' => [],
                'distribution_stats' => [],
            ],
        ];
    }

    private function buildAnalytics(?array $allowedClassifications = null): array
    {
        $query = PromoArchive::query();
        if ($allowedClassifications !== null) {
            $query->whereIn('security_classification', $allowedClassifications);
        }
        $archives = $query->get();

        $window = ArchivalCompliance::recentDateWindow(7);
        $growthLabels = [];
        $growthData = [];
        foreach ($window['dates'] as $day) {
            $growthLabels[] = $day['label'];
            $growthData[] = $archives->filter(fn (PromoArchive $a) => ($a->production_date?->format('Y-m-d') ?? $a->created_at?->format('Y-m-d')) <= $day['key'])->count();
        }

        $materialStats = [];
        foreach (PromoArchive::SECTIONS as $secKey => $secLabel) {
            $cnt = $archives->where('archive_section', $secKey)->count();
            if ($cnt > 0) {
                $materialStats[str_replace('Arsip ', '', $secLabel)] = $cnt;
            }
        }

        $creativeTeamStats = $archives
            ->groupBy(fn (PromoArchive $a) => $a->creative_team ?: $a->producer_name)
            ->map(fn ($items) => $items->count())
            ->sortDesc()
            ->take(6)
            ->toArray();

        $distributionStats = $archives
            ->groupBy(fn (PromoArchive $a) => $a->distribution_channel ?: 'TV On-Air')
            ->map(fn ($items) => $items->count())
            ->sortDesc()
            ->toArray();

        $uniqueCampaigns = $archives->pluck('campaign_name')->filter()->unique()->count();

        $retentionAttention = $archives->filter(function (PromoArchive $a): bool {
            $eval = ArchivalCompliance::evaluateRetention(
                $a->retention_until,
                $a->broadcast_start_date ?? $a->production_date ?? $a->created_at,
                (int) ($a->active_retention_years ?? 1),
                (int) ($a->inactive_retention_years ?? 2),
            );

            return $eval['needs_attention'];
        })->count();

        return [
            'total_video' => $archives->where('media_type', 'video')->count(),
            'total_audio' => $archives->where('media_type', 'audio')->count(),
            'total_foto' => $archives->where('media_type', 'foto')->count(),
            'total_desain' => $archives->where('media_type', 'desain')->count(),
            'total_produksi' => $archives->count(),
            'total_kampanye' => $uniqueCampaigns,
            'recent_added' => $archives->filter(fn (PromoArchive $a) => $a->created_at && $a->created_at->gte(now()->subDays(7)))->count(),
            'total_storage_bytes' => (int) $archives->sum('file_size'),
            'active_loans' => PromoLoan::query()->where('status', 'dipinjam')->count(),
            'retention_attention_count' => $retentionAttention,
            'growth_series' => [
                'labels' => $growthLabels,
                'data' => $growthData,
                'range_label' => $window['range_label'],
            ],
            'material_stats' => $materialStats,
            'creative_team_stats' => $creativeTeamStats,
            'distribution_stats' => $distributionStats,
        ];
    }

    private function parseFileSizeToBytes(string $input): int
    {
        $clean = strtoupper(trim($input));
        if (! preg_match('/^([\d.,]+)\s*(GIGA|GIGABYTE|GB|G|MEGA|MEGABYTE|MB|M|KILO|KILOBYTE|KB|K|BYTE|B)?$/', $clean, $m)) {
            return 0;
        }
        $num = (float) str_replace(',', '.', $m[1]);
        $unit = $m[2] ?? 'MB';

        return match ($unit) {
            'GIGA', 'GIGABYTE', 'GB', 'G' => (int) round($num * 1073741824),
            'MEGA', 'MEGABYTE', 'MB', 'M' => (int) round($num * 1048576),
            'KILO', 'KILOBYTE', 'KB', 'K' => (int) round($num * 1024),
            'BYTE', 'B' => (int) round($num),
            default => (int) round($num * 1048576),
        };
    }

    private function findOrCreatePromoFolderForCategory(int $categoryId): ?int
    {
        $category = PromoCategory::find($categoryId);
        if (! $category) {
            return null;
        }
        $baseName = trim($category->name);
        $folderName = preg_match('/^paket\s+/i', $baseName) ? $baseName : ('Paket '.$baseName);
        $folderPath = '/promo/'.date('Y').'/'.Str::slug($baseName);

        $existing = PromoFolder::query()
            ->whereRaw('LOWER(name) = ?', [Str::lower($folderName)])
            ->orWhereRaw('LOWER(name) = ?', [Str::lower($baseName)])
            ->orWhere('path', $folderPath)
            ->first();

        if ($existing) {
            return $existing->id;
        }

        return PromoFolder::create([
            'name' => $folderName,
            'path' => $folderPath,
            'description' => 'Folder otomatis untuk '.$folderName,
        ])->id;
    }

    private function generateArchiveNumber(string $section): string
    {
        $prefix = match ($section) {
            'ilm' => 'ILM',
            'audio' => 'AUD',
            'desain' => 'DSN',
            'foto' => 'FTO',
            'produksi' => 'PRD',
            default => 'PRM',
        };
        $year = now()->format('Y');
        $seq = PromoArchive::query()->count() + 1;
        do {
            $code = sprintf('%s-%s-%04d', $prefix, $year, $seq);
            $seq++;
        } while (PromoArchive::query()->where('archive_number', $code)->exists());

        return $code;
    }

    private function logActivity(Request $request, string $action, string $targetType, string $targetLabel, string $details): void
    {
        $user = Auth::user();
        PromoActivityLog::create([
            'user_id' => $user?->id,
            'user_name' => $user?->name ?? 'System',
            'user_role' => $user?->role_label ?? 'System',
            'action' => $action,
            'target_type' => $targetType,
            'target_label' => $targetLabel,
            'details' => $details,
            'ip_address' => $request->ip(),
        ]);
    }

    private function forbiddenResponse(string $message): JsonResponse
    {
        return response()->json(['success' => false, 'message' => $message], 403);
    }
}
