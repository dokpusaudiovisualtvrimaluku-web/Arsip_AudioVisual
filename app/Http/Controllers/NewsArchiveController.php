<?php

namespace App\Http\Controllers;

use App\Models\ArchiveAuditLog;
use App\Models\NewsActivityLog;
use App\Models\NewsArchive;
use App\Models\NewsCategory;
use App\Models\NewsFolder;
use App\Models\NewsLoan;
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

class NewsArchiveController extends Controller
{
    public function index(): View
    {
        $isAuthenticated = Auth::check();
        $payload = $isAuthenticated ? $this->buildPayload(Auth::user()) : $this->emptyPayload();

        return view('berita.index', [
            'isAuthenticated' => $isAuthenticated,
            'initialData' => $payload,
            'newsRoles' => User::NEWS_ROLES,
            'mediaTypes' => NewsArchive::MEDIA_TYPES,
            'sectionsList' => NewsArchive::SECTIONS,
            'statusesList' => NewsArchive::STATUSES,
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

        $this->logActivity($request, 'LOGIN_NEWSROOM', 'User', $user->username, 'Masuk ke Newsroom Digital Archive sebagai '.$user->role_label);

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
            $user = Auth::user();
            $this->logActivity($request, 'LOGOUT_NEWSROOM', 'User', $user->username, 'Keluar dari Newsroom Digital Archive');
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->json([
            'success' => true,
            'message' => 'Anda telah keluar dari Newsroom Digital Archive.',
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

    public function streamPrivateMedia(Request $request, NewsArchive $newsArchive): BinaryFileResponse|JsonResponse
    {
        $user = Auth::user();
        $secClass = $newsArchive->security_classification ?: ($newsArchive->is_restricted ? 'terbatas' : 'biasa');

        if (($newsArchive->is_restricted && ! $user->canNewsAction('view_restricted')) || ! ArchivalCompliance::canAccess($user, $secClass, 'berita')) {
            $this->logActivity($request, 'AKSES_DITOLAK', 'NewsArchive', $newsArchive->archive_number, 'Percobaan akses media ditolak (klasifikasi: '.$secClass.').');
            ArchiveAuditLog::record($request, 'berita', 'AKSES_DITOLAK', 'NewsArchive', $newsArchive->id, $newsArchive->archive_number, 'Akses media privat ditolak sesuai Perdir TVRI No. 3/2022.', $secClass);

            return $this->forbiddenResponse('Akses ditolak: Arsip berklasifikasi '.(ArchivalCompliance::SECURITY_CLASSIFICATIONS[$secClass] ?? $secClass).' memerlukan otorisasi khusus.');
        }

        if (! $newsArchive->media_path || ! Storage::disk('local')->exists($newsArchive->media_path)) {
            return response()->json(['success' => false, 'message' => 'File media tidak ditemukan di penyimpanan privat.'], 404);
        }

        $action = $request->boolean('download') ? 'UNDUH_MEDIA' : 'LIHAT_MEDIA';
        $this->logActivity($request, $action, 'NewsArchive', $newsArchive->archive_number, ($action === 'UNDUH_MEDIA' ? 'Mengunduh' : 'Mengakses/memutar').' media arsip "'.$newsArchive->title.'"');
        ArchiveAuditLog::record($request, 'berita', $action, 'NewsArchive', $newsArchive->id, $newsArchive->archive_number, 'Akses media privat arsip "'.$newsArchive->title.'"', $secClass);

        $fullPath = Storage::disk('local')->path($newsArchive->media_path);
        $disposition = $request->boolean('download') ? 'attachment' : 'inline';

        return response()->file($fullPath, [
            'Content-Type' => $newsArchive->mime_type ?: 'application/octet-stream',
            'Content-Disposition' => $disposition.'; filename="'.($newsArchive->original_filename ?: basename($fullPath)).'"',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function verifyArchiveIntegrity(Request $request, NewsArchive $newsArchive): JsonResponse
    {
        $user = Auth::user();
        $secClass = $newsArchive->security_classification ?: ($newsArchive->is_restricted ? 'terbatas' : 'biasa');

        if (($newsArchive->is_restricted && ! $user->canNewsAction('view_restricted')) || ! ArchivalCompliance::canAccess($user, $secClass, 'berita')) {
            return $this->forbiddenResponse('Akses ditolak untuk memverifikasi integritas arsip ini.');
        }

        $verification = ArchivalCompliance::verifyIntegrity('local', $newsArchive->media_path, $newsArchive->file_checksum);

        if ($verification['status'] === 'generated' && $verification['actual']) {
            $newsArchive->update([
                'file_checksum' => $verification['actual'],
                'checksum_verified_at' => now(),
            ]);
        } elseif ($verification['matched']) {
            $newsArchive->update(['checksum_verified_at' => now()]);
        }

        $this->logActivity($request, 'VERIFIKASI_CHECKSUM', 'NewsArchive', $newsArchive->archive_number, 'Verifikasi integritas SHA-256: '.$verification['label']);
        ArchiveAuditLog::record($request, 'berita', 'VERIFIKASI_CHECKSUM', 'NewsArchive', $newsArchive->id, $newsArchive->archive_number, $verification['label'], $secClass);

        $itemLogs = NewsActivityLog::query()
            ->where('target_label', $newsArchive->archive_number)
            ->latest('id')
            ->take(15)
            ->get()
            ->map
            ->toFrontendArray()
            ->values();

        return response()->json([
            'success' => true,
            'verification' => $verification,
            'archive' => $newsArchive->fresh()->load(['category', 'folder'])->toFrontendArray(),
            'audit_logs' => $itemLogs,
        ]);
    }

    public function storeArchive(Request $request): JsonResponse
    {
        $user = Auth::user();
        if (! $user->canNewsAction('upload_archive')) {
            return $this->forbiddenResponse('Jabatan Anda ('.$user->role_label.') tidak memiliki izin mengunggah arsip berita.');
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'news_category_id' => ['nullable', 'exists:news_categories,id'],
            'category_name' => ['nullable', 'string', 'max:120'],
            'news_folder_id' => ['nullable', 'exists:news_folders,id'],
            'media_type' => ['required', Rule::in(array_keys(NewsArchive::MEDIA_TYPES))],
            'archive_section' => ['required', Rule::in(array_keys(NewsArchive::SECTIONS))],
            'coverage_date' => ['nullable', 'date'],
            'production_date' => ['nullable', 'date'],
            'broadcast_date' => ['nullable', 'date'],
            'reporter_name' => ['required', 'string', 'max:120'],
            'cameraman_name' => ['nullable', 'string', 'max:120'],
            'editor_name' => ['nullable', 'string', 'max:120'],
            'source_person' => ['nullable', 'string', 'max:180'],
            'location' => ['nullable', 'string', 'max:180'],
            'media_duration' => ['nullable', 'string', 'max:30'],
            'file_format' => ['nullable', 'string', 'max:30'],
            'description' => ['required', 'string', 'max:4000'],
            'keywords' => ['nullable', 'string', 'max:1000'],
            'status' => ['nullable', Rule::in(array_keys(NewsArchive::STATUSES))],
            'is_restricted' => ['nullable', 'boolean'],
            'classification_code' => ['nullable', 'string', 'max:40'],
            'resolution' => ['nullable', 'string', 'max:60'],
            'copyright_license' => ['nullable', 'string', 'max:180'],
            'responsible_person' => ['nullable', 'string', 'max:120'],
            'security_classification' => ['nullable', Rule::in(array_keys(ArchivalCompliance::SECURITY_CLASSIFICATIONS))],
            'active_retention_years' => ['nullable', 'integer', 'min:0', 'max:100'],
            'inactive_retention_years' => ['nullable', 'integer', 'min:0', 'max:100'],
            'retention_until' => ['nullable', 'date'],
            'final_disposition' => ['nullable', Rule::in(array_keys(ArchivalCompliance::FINAL_DISPOSITIONS))],
            'thumbnail_url' => ['nullable', 'string', 'max:2048'],
            'external_media_url' => ['nullable', 'url', 'max:2048'],
            'media_file' => ['nullable', 'file', 'max:102400'],
            'thumbnail_file' => ['nullable', 'image', 'max:4096'],
        ]);

        // Kamerawan hanya boleh upload video & foto sesuai aturan jabatan
        if ($user->news_role === 'kamerawan' && ! in_array($validated['media_type'], ['video', 'foto'], true)) {
            return $this->forbiddenResponse('Jabatan Kamerawan hanya diperbolehkan mengunggah arsip Video dan Foto liputan.');
        }

        $securityClass = $validated['security_classification']
            ?? (((bool) ($validated['is_restricted'] ?? false) || $validated['archive_section'] === 'investigasi') ? 'terbatas' : 'biasa');
        $isRestricted = (bool) ($validated['is_restricted'] ?? false)
            || $validated['archive_section'] === 'investigasi'
            || $securityClass !== 'biasa';

        if (($isRestricted && ! $user->canNewsAction('view_restricted')) || ! ArchivalCompliance::canAccess($user, $securityClass, 'berita')) {
            return $this->forbiddenResponse('Jabatan Anda tidak berwenang mengunggah arsip berklasifikasi '.(ArchivalCompliance::SECURITY_CLASSIFICATIONS[$securityClass] ?? $securityClass).'.');
        }

        $mediaPath = null;
        $fileSize = 0;
        $origName = null;
        $mimeType = null;
        $fileChecksum = null;
        $fileFormat = strtoupper($validated['file_format'] ?? match ($validated['media_type']) {
            'video' => 'MP4',
            'audio' => 'MP3',
            'foto' => 'JPG',
            default => 'PDF',
        });

        // Pisahkan file media ke private storage (di luar folder public/)
        if ($request->hasFile('media_file')) {
            $file = $request->file('media_file');
            $mediaPath = $file->store('news-archives/'.date('Y/m'), 'local');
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
            $thumbStored = $request->file('thumbnail_file')->store('news-thumbnails', 'public');
            $thumbnailUrl = '/storage/'.$thumbStored;
        }

        $categoryId = $validated['news_category_id'] ?? null;
        if (! $categoryId && ! empty($validated['category_name'])) {
            $catName = trim($validated['category_name']);
            if ($catName !== '') {
                $existingCat = NewsCategory::query()
                    ->whereRaw('LOWER(name) = ?', [Str::lower($catName)])
                    ->first();

                if ($existingCat) {
                    $categoryId = $existingCat->id;
                } else {
                    $newCat = NewsCategory::create([
                        'name' => $catName,
                        'slug' => Str::slug($catName) . '-' . random_int(10, 99),
                        'color' => '#0b3b75',
                        'description' => 'Kategori berita dari penginputan arsip.',
                    ]);
                    $categoryId = $newCat->id;
                }
            }
        }

        $folderId = $validated['news_folder_id'] ?? null;
        if (! $folderId && $categoryId) {
            $folderId = $this->findOrCreateFolderForCategory($categoryId);
        }

        $archiveNumber = $this->generateArchiveNumber($validated['archive_section']);
        $coverageDate = $validated['coverage_date'] ?? now()->format('Y-m-d');
        $activeYears = (int) ($validated['active_retention_years'] ?? 2);
        $inactiveYears = (int) ($validated['inactive_retention_years'] ?? 3);
        $retentionUntil = $validated['retention_until'] ?? ArchivalCompliance::computeRetentionUntil(
            $validated['broadcast_date'] ?? $coverageDate,
            $activeYears,
            $inactiveYears,
        );

        $archive = NewsArchive::create([
            'archive_number' => $archiveNumber,
            'classification_code' => ! empty($validated['classification_code']) ? trim($validated['classification_code']) : 'BR.01.01',
            'title' => $validated['title'],
            'news_category_id' => $categoryId,
            'news_folder_id' => $folderId,
            'media_type' => $validated['media_type'],
            'archive_section' => $validated['archive_section'],
            'coverage_date' => $coverageDate,
            'production_date' => $validated['production_date'] ?? null,
            'broadcast_date' => $validated['broadcast_date'] ?? null,
            'reporter_name' => $validated['reporter_name'],
            'cameraman_name' => $validated['cameraman_name'] ?? null,
            'editor_name' => $validated['editor_name'] ?? null,
            'source_person' => $validated['source_person'] ?? null,
            'location' => $validated['location'] ?? null,
            'media_duration' => $validated['media_duration'] ?? ($validated['media_type'] === 'foto' || $validated['media_type'] === 'dokumen' ? '-' : '00:00'),
            'file_format' => $fileFormat,
            'file_size' => $fileSize,
            'resolution' => ! empty($validated['resolution']) ? $validated['resolution'] : '1920 × 1080',
            'copyright_license' => ! empty($validated['copyright_license']) ? $validated['copyright_license'] : 'Hak Cipta LPP TVRI Stasiun Maluku',
            'responsible_person' => ! empty($validated['responsible_person']) ? $validated['responsible_person'] : $validated['reporter_name'],
            'description' => $validated['description'],
            'keywords' => $validated['keywords'] ?? null,
            'status' => $isRestricted ? 'terbatas' : ($validated['status'] ?? 'tersedia'),
            'is_restricted' => $isRestricted,
            'security_classification' => $securityClass,
            'active_retention_years' => $activeYears,
            'inactive_retention_years' => $inactiveYears,
            'retention_until' => $retentionUntil,
            'final_disposition' => $validated['final_disposition'] ?? 'permanen',
            'thumbnail_url' => $thumbnailUrl,
            'media_path' => $mediaPath,
            'external_media_url' => $validated['external_media_url'] ?? null,
            'original_filename' => $origName,
            'mime_type' => $mimeType,
            'file_checksum' => $fileChecksum,
            'checksum_verified_at' => $fileChecksum ? now() : null,
            'uploaded_by' => $user->id,
        ]);

        $this->logActivity(
            $request,
            $isRestricted ? 'UPLOAD_INVESTIGASI' : 'UPLOAD_ARSIP',
            'NewsArchive',
            $archive->archive_number,
            'Mengunggah arsip "'.$archive->title.'" ('.$archive->file_format.')'
        );

        return response()->json([
            'success' => true,
            'message' => 'Arsip '.$archive->archive_number.' berhasil disimpan ke penyimpanan aman.',
            'data' => $this->buildPayload($user),
        ], 201);
    }

    public function updateArchive(Request $request, NewsArchive $newsArchive): JsonResponse
    {
        $user = Auth::user();
        $canEditAny = $user->canNewsAction('edit_any_archive');
        $isOwner = $newsArchive->uploaded_by === $user->id && $user->canNewsAction('edit_own_archive');

        if (! $canEditAny && ! $isOwner) {
            return $this->forbiddenResponse('Anda hanya dapat mengubah arsip liputan milik Anda sendiri atau memerlukan izin redaksi/arsip.');
        }

        if ($newsArchive->is_restricted && ! $user->canNewsAction('view_restricted')) {
            return $this->forbiddenResponse('Akses terbatas: Anda tidak diizinkan mengubah arsip investigasi.');
        }

        $validated = $request->validate([
            'title' => ['sometimes', 'required', 'string', 'max:255'],
            'news_category_id' => ['nullable', 'exists:news_categories,id'],
            'category_name' => ['nullable', 'string', 'max:120'],
            'news_folder_id' => ['nullable', 'exists:news_folders,id'],
            'media_type' => ['sometimes', Rule::in(array_keys(NewsArchive::MEDIA_TYPES))],
            'archive_section' => ['sometimes', Rule::in(array_keys(NewsArchive::SECTIONS))],
            'coverage_date' => ['nullable', 'date'],
            'production_date' => ['nullable', 'date'],
            'broadcast_date' => ['nullable', 'date'],
            'reporter_name' => ['sometimes', 'required', 'string', 'max:120'],
            'cameraman_name' => ['nullable', 'string', 'max:120'],
            'editor_name' => ['nullable', 'string', 'max:120'],
            'source_person' => ['nullable', 'string', 'max:180'],
            'location' => ['nullable', 'string', 'max:180'],
            'media_duration' => ['nullable', 'string', 'max:30'],
            'file_format' => ['nullable', 'string', 'max:30'],
            'description' => ['sometimes', 'required', 'string', 'max:4000'],
            'keywords' => ['nullable', 'string', 'max:1000'],
            'status' => ['sometimes', Rule::in(array_keys(NewsArchive::STATUSES))],
            'is_restricted' => ['nullable', 'boolean'],
            'classification_code' => ['nullable', 'string', 'max:40'],
            'resolution' => ['nullable', 'string', 'max:60'],
            'copyright_license' => ['nullable', 'string', 'max:180'],
            'responsible_person' => ['nullable', 'string', 'max:120'],
            'security_classification' => ['nullable', Rule::in(array_keys(ArchivalCompliance::SECURITY_CLASSIFICATIONS))],
            'active_retention_years' => ['nullable', 'integer', 'min:0', 'max:100'],
            'inactive_retention_years' => ['nullable', 'integer', 'min:0', 'max:100'],
            'retention_until' => ['nullable', 'date'],
            'final_disposition' => ['nullable', Rule::in(array_keys(ArchivalCompliance::FINAL_DISPOSITIONS))],
            'thumbnail_url' => ['nullable', 'string', 'max:2048'],
            'external_media_url' => ['nullable', 'url', 'max:2048'],
            'media_file' => ['nullable', 'file', 'max:102400'],
            'thumbnail_file' => ['nullable', 'image', 'max:4096'],
        ]);

        if (empty($validated['news_category_id']) && ! empty($validated['category_name'])) {
            $catName = trim($validated['category_name']);
            if ($catName !== '') {
                $existingCat = NewsCategory::query()
                    ->whereRaw('LOWER(name) = ?', [Str::lower($catName)])
                    ->first();
                if ($existingCat) {
                    $validated['news_category_id'] = $existingCat->id;
                } else {
                    $newCat = NewsCategory::create([
                        'name' => $catName,
                        'slug' => Str::slug($catName) . '-' . random_int(10, 99),
                        'color' => '#0b3b75',
                        'description' => 'Kategori berita dari pembaruan arsip.',
                    ]);
                    $validated['news_category_id'] = $newCat->id;
                }
            }
        }
        unset($validated['category_name'], $validated['media_file'], $validated['thumbnail_file']);

        if (isset($validated['security_classification'])) {
            if (! ArchivalCompliance::canAccess($user, $validated['security_classification'], 'berita')) {
                return $this->forbiddenResponse('Jabatan Anda tidak berwenang menetapkan klasifikasi keamanan tersebut.');
            }
            $validated['is_restricted'] = $validated['security_classification'] !== 'biasa';
        }

        if ($request->hasFile('media_file')) {
            if ($newsArchive->media_path && Storage::disk('local')->exists($newsArchive->media_path)) {
                Storage::disk('local')->delete($newsArchive->media_path);
            }
            $file = $request->file('media_file');
            $validated['media_path'] = $file->store('news-archives/' . date('Y/m'), 'local');
            $validated['file_size'] = $file->getSize() ?: 0;
            $validated['original_filename'] = $file->getClientOriginalName();
            $validated['mime_type'] = $file->getMimeType();
            $validated['file_checksum'] = ArchivalCompliance::computeChecksum('local', $validated['media_path']);
            $ext = strtoupper($file->getClientOriginalExtension());
            if ($ext !== '') {
                $validated['file_format'] = $ext;
            }
        }

        if ($request->hasFile('thumbnail_file')) {
            if ($newsArchive->thumbnail_url && str_starts_with($newsArchive->thumbnail_url, '/storage/news-thumbnails/')) {
                Storage::disk('public')->delete(ltrim(substr($newsArchive->thumbnail_url, strlen('/storage/')), '/'));
            }
            $thumbStored = $request->file('thumbnail_file')->store('news-thumbnails', 'public');
            $validated['thumbnail_url'] = '/storage/' . $thumbStored;
        }

        if (empty($validated['news_folder_id']) && ! empty($validated['news_category_id'])) {
            $validated['news_folder_id'] = $this->findOrCreateFolderForCategory((int) $validated['news_category_id']);
        }

        $newsArchive->update($validated);

        $this->logActivity($request, 'EDIT_METADATA', 'NewsArchive', $newsArchive->archive_number, 'Memperbarui arsip "' . $newsArchive->title . '"');

        return response()->json([
            'success' => true,
            'message' => 'Arsip ' . $newsArchive->archive_number . ' berhasil diperbarui.',
            'data' => $this->buildPayload($user),
        ]);
    }

    public function destroyArchive(Request $request, NewsArchive $newsArchive): JsonResponse
    {
        $user = Auth::user();
        if (! $user->canNewsAction('delete_archive')) {
            return $this->forbiddenResponse('Hanya Super Admin, Admin Redaksi, atau Admin Arsip yang dapat menghapus arsip.');
        }

        $label = $newsArchive->archive_number;
        $title = $newsArchive->title;

        if ($newsArchive->media_path && Storage::disk('local')->exists($newsArchive->media_path)) {
            Storage::disk('local')->delete($newsArchive->media_path);
        }

        if ($newsArchive->thumbnail_url && str_starts_with($newsArchive->thumbnail_url, '/storage/news-thumbnails/')) {
            Storage::disk('public')->delete(ltrim(substr($newsArchive->thumbnail_url, strlen('/storage/')), '/'));
        }

        $newsArchive->delete();

        $this->logActivity($request, 'HAPUS_ARSIP', 'NewsArchive', $label, 'Menghapus arsip "'.$title.'"');

        return response()->json([
            'success' => true,
            'message' => 'Arsip '.$label.' berhasil dihapus.',
            'data' => $this->buildPayload($user),
        ]);
    }

    public function storeCategory(Request $request): JsonResponse
    {
        $user = Auth::user();
        if (! $user->canNewsAction('manage_categories')) {
            return $this->forbiddenResponse('Anda tidak memiliki izin mengelola kategori berita.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120', 'unique:news_categories,name'],
            'color' => ['nullable', 'string', 'max:20'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        $cat = NewsCategory::create([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']).'-'.random_int(10, 99),
            'color' => $validated['color'] ?: '#0b3b75',
            'description' => $validated['description'] ?? null,
        ]);

        $this->findOrCreateFolderForCategory($cat->id);

        $this->logActivity($request, 'TAMBAH_KATEGORI', 'NewsCategory', $cat->name, 'Menambahkan paket/kategori berita baru.');

        return response()->json([
            'success' => true,
            'message' => 'Paket "' . $cat->name . '" & foldernya berhasil ditambahkan.',
            'data' => $this->buildPayload($user),
        ], 201);
    }

    public function destroyCategory(Request $request, NewsCategory $newsCategory): JsonResponse
    {
        $user = Auth::user();
        if (! $user->canNewsAction('manage_categories')) {
            return $this->forbiddenResponse('Anda tidak memiliki izin menghapus kategori berita.');
        }

        $name = $newsCategory->name;
        $newsCategory->delete();
        $this->logActivity($request, 'HAPUS_KATEGORI', 'NewsCategory', $name, 'Menghapus kategori berita.');

        return response()->json([
            'success' => true,
            'message' => 'Kategori "'.$name.'" berhasil dihapus.',
            'data' => $this->buildPayload($user),
        ]);
    }

    public function storeFolder(Request $request): JsonResponse
    {
        $user = Auth::user();
        if (! $user->canNewsAction('manage_folders')) {
            return $this->forbiddenResponse('Anda tidak memiliki izin mengelola folder arsip.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'parent_id' => ['nullable', 'exists:news_folders,id'],
            'description' => ['nullable', 'string', 'max:500'],
            'is_restricted' => ['nullable', 'boolean'],
        ]);

        $parent = ! empty($validated['parent_id']) ? NewsFolder::find($validated['parent_id']) : null;
        $basePath = $parent ? rtrim($parent->path, '/') : '/'.date('Y');
        $path = $basePath.'/'.Str::slug($validated['name']);
        if (NewsFolder::where('path', $path)->exists()) {
            $path .= '-'.random_int(10, 99);
        }

        $folder = NewsFolder::create([
            'name' => $validated['name'],
            'path' => $path,
            'parent_id' => $parent?->id,
            'description' => $validated['description'] ?? null,
            'is_restricted' => (bool) ($validated['is_restricted'] ?? false),
            'created_by' => $user->id,
        ]);

        $this->logActivity($request, 'BUAT_FOLDER', 'NewsFolder', $folder->path, 'Membuat folder arsip baru "'.$folder->name.'"');

        return response()->json([
            'success' => true,
            'message' => 'Folder arsip "'.$folder->name.'" berhasil dibuat.',
            'data' => $this->buildPayload($user),
        ], 201);
    }

    public function storeLoan(Request $request): JsonResponse
    {
        $user = Auth::user();
        if (! $user->canNewsAction('manage_loans')) {
            return $this->forbiddenResponse('Hanya Admin Arsip, Admin Redaksi, Kepala Unit Berita, atau Super Admin yang dapat mencatat peminjaman.');
        }

        $validated = $request->validate([
            'news_archive_id' => ['required', 'exists:news_archives,id'],
            'borrower_name' => ['required', 'string', 'max:120'],
            'borrower_unit' => ['required', 'string', 'max:120'],
            'borrower_contact' => ['nullable', 'string', 'max:60'],
            'purpose' => ['required', 'string', 'max:1000'],
            'borrowed_at' => ['required', 'date'],
            'due_date' => ['required', 'date', 'after_or_equal:borrowed_at'],
        ]);

        $archive = NewsArchive::findOrFail($validated['news_archive_id']);
        $loanCode = sprintf('PJM-%s-%03d', date('Y'), NewsLoan::query()->count() + 1);
        while (NewsLoan::where('loan_code', $loanCode)->exists()) {
            $loanCode = sprintf('PJM-%s-%03d', date('Y'), random_int(100, 999));
        }

        $loan = NewsLoan::create([
            'loan_code' => $loanCode,
            'news_archive_id' => $archive->id,
            'borrower_name' => $validated['borrower_name'],
            'borrower_unit' => $validated['borrower_unit'],
            'borrower_contact' => $validated['borrower_contact'] ?? null,
            'purpose' => $validated['purpose'],
            'borrowed_at' => $validated['borrowed_at'],
            'due_date' => $validated['due_date'],
            'status' => 'dipinjam',
            'handled_by' => $user->id,
        ]);

        if (! $archive->is_restricted) {
            $archive->update(['status' => 'dipinjam']);
        }

        $this->logActivity($request, 'PEMINJAMAN_ARSIP', 'NewsLoan', $loan->loan_code, 'Peminjaman '.$archive->archive_number.' oleh '.$loan->borrower_name.' ('.$loan->borrower_unit.')');

        return response()->json([
            'success' => true,
            'message' => 'Peminjaman '.$loan->loan_code.' berhasil dicatat.',
            'data' => $this->buildPayload($user),
        ], 201);
    }

    public function returnLoan(Request $request, NewsLoan $newsLoan): JsonResponse
    {
        $user = Auth::user();
        if (! $user->canNewsAction('manage_loans')) {
            return $this->forbiddenResponse('Anda tidak memiliki izin mencatat pengembalian arsip.');
        }

        $validated = $request->validate([
            'returned_at' => ['required', 'date'],
            'return_condition' => ['required', 'string', 'max:120'],
            'return_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $newsLoan->update([
            'returned_at' => $validated['returned_at'],
            'return_condition' => $validated['return_condition'],
            'return_notes' => $validated['return_notes'] ?? null,
            'status' => 'dikembalikan',
            'handled_by' => $user->id,
        ]);

        if ($newsLoan->archive) {
            $newsLoan->archive->update([
                'status' => $newsLoan->archive->is_restricted ? 'terbatas' : 'tersedia',
            ]);
        }

        $this->logActivity($request, 'PENGEMBALIAN_ARSIP', 'NewsLoan', $newsLoan->loan_code, 'Pengembalian arsip '.($newsLoan->archive?->archive_number ?? '').' - Kondisi: '.$validated['return_condition']);

        return response()->json([
            'success' => true,
            'message' => 'Pengembalian arsip '.$newsLoan->loan_code.' berhasil dicatat.',
            'data' => $this->buildPayload($user),
        ]);
    }

    public function storeUser(Request $request): JsonResponse
    {
        $admin = Auth::user();
        if (! $admin->canNewsAction('manage_users')) {
            return $this->forbiddenResponse('Hanya Super Admin yang dapat menambah atau mengatur pengguna.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'username' => ['required', 'string', 'max:60', 'unique:users,username'],
            'email' => ['required', 'email', 'max:180', 'unique:users,email'],
            'role' => ['required', Rule::in(array_keys(User::NEWS_ROLES))],
            'password' => ['required', 'string', 'min:6'],
        ]);

        $newUser = User::create([
            'name' => $validated['name'],
            'username' => $validated['username'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'jabatan' => User::NEWS_ROLES[$validated['role']],
            'password' => Hash::make($validated['password']),
            'email_verified_at' => now(),
        ]);

        $this->logActivity($request, 'TAMBAH_PENGGUNA', 'User', $newUser->username, 'Menambahkan pengguna '.$newUser->name.' ('.$newUser->jabatan.')');

        return response()->json([
            'success' => true,
            'message' => 'Pengguna '.$newUser->name.' berhasil dibuat.',
            'data' => $this->buildPayload($admin),
        ], 201);
    }

    public function updateUserRole(Request $request, User $user): JsonResponse
    {
        $admin = Auth::user();
        if (! $admin->canNewsAction('manage_users')) {
            return $this->forbiddenResponse('Hanya Super Admin yang dapat mengubah hak akses pengguna.');
        }

        $validated = $request->validate([
            'role' => ['required', Rule::in(array_keys(User::NEWS_ROLES))],
            'name' => ['sometimes', 'string', 'max:120'],
        ]);

        $user->update([
            'role' => $validated['role'],
            'jabatan' => User::NEWS_ROLES[$validated['role']],
            'name' => $validated['name'] ?? $user->name,
        ]);

        $this->logActivity($request, 'UBAH_HAK_AKSES', 'User', $user->username, 'Mengubah jabatan menjadi '.User::NEWS_ROLES[$validated['role']]);

        return response()->json([
            'success' => true,
            'message' => 'Hak akses '.$user->name.' diperbarui menjadi '.User::NEWS_ROLES[$validated['role']].'.',
            'data' => $this->buildPayload($admin),
        ]);
    }

    public function exportPdfReport(Request $request): View
    {
        $user = Auth::user();
        $canRestricted = $user?->canNewsAction('view_restricted') ?? false;
        $mediaFilter = $request->query('media_type', 'all');
        $sectionFilter = $request->query('section', 'all');

        $query = NewsArchive::query()->with(['category', 'folder'])->latest('id');
        $allowedSec = ArchivalCompliance::allowedClassifications($user, 'berita');
        $query->whereIn('security_classification', $allowedSec);
        if (! $canRestricted) {
            $query->where('is_restricted', false);
        }
        if ($mediaFilter !== 'all' && array_key_exists($mediaFilter, NewsArchive::MEDIA_TYPES)) {
            $query->where('media_type', $mediaFilter);
        }
        if ($sectionFilter !== 'all' && array_key_exists($sectionFilter, NewsArchive::SECTIONS)) {
            $query->where('archive_section', $sectionFilter);
        }

        $archives = $query->get();
        $loans = NewsLoan::query()->with('archive')->latest('id')->get();

        return view('berita.report-pdf', [
            'generatedAt' => now()->format('d F Y, H:i').' WIT',
            'generatedBy' => $user?->name ?? 'Admin TVRI Maluku',
            'generatedRole' => $user?->role_label ?? 'Super Admin',
            'mediaFilter' => $mediaFilter,
            'sectionFilter' => $sectionFilter,
            'analytics' => $this->buildAnalytics($canRestricted),
            'archives' => $archives,
            'loans' => $loans,
        ]);
    }

    public function exportBackup(Request $request): StreamedResponse|JsonResponse
    {
        $user = Auth::user();
        if (! $user->canNewsAction('backup_data')) {
            return $this->forbiddenResponse('Hanya Super Admin atau Admin Arsip yang dapat mengunduh backup database arsip.');
        }

        $this->logActivity($request, 'BACKUP_DATABASE', 'System', 'newsroom-backup.json', 'Mengunduh snapshot backup metadata arsip Unit Kerja Berita.');

        $snapshot = [
            'system' => 'ARSIP AUDIO VISUAL UNIT KERJA BERITA TVRI MALUKU',
            'exported_at' => now()->toIso8601String(),
            'exported_by' => $user->name.' ('.$user->role_label.')',
            'categories' => NewsCategory::all(),
            'folders' => NewsFolder::all(),
            'archives' => NewsArchive::all(),
            'loans' => NewsLoan::all(),
            'activity_logs' => NewsActivityLog::latest('id')->take(200)->get(),
        ];

        $filename = 'backup-arsip-berita-tvri-maluku-'.now()->format('Ymd-His').'.json';

        return response()->streamDownload(function () use ($snapshot) {
            echo json_encode($snapshot, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        }, $filename, [
            'Content-Type' => 'application/json',
        ]);
    }

    private function buildPayload(User $user): array
    {
        $canRestricted = $user->canNewsAction('view_restricted');
        $allowedSec = ArchivalCompliance::allowedClassifications($user, 'berita');

        $archivesQuery = NewsArchive::query()->with(['category', 'folder'])->whereIn('security_classification', $allowedSec)->latest('id');
        if (! $canRestricted) {
            $archivesQuery->where('is_restricted', false);
        }
        $archives = $archivesQuery->get()->map->toFrontendArray()->values();

        $categories = NewsCategory::query()->withCount('archives')->orderBy('name')->get()->map->toFrontendArray()->values();

        $foldersQuery = NewsFolder::query()->withCount('archives')->orderBy('path');
        if (! $canRestricted) {
            $foldersQuery->where('is_restricted', false);
        }
        $folders = $foldersQuery->get()->map->toFrontendArray()->values();

        $loans = NewsLoan::query()->with(['archive', 'handler'])->latest('id')->get()->map->toFrontendArray()->values();
        $logs = NewsActivityLog::query()->latest('id')->take(50)->get()->map->toFrontendArray()->values();

        $users = $user->canNewsAction('manage_users')
            ? User::query()->orderBy('id')->get()->map(fn (User $u) => [
                'id' => $u->id,
                'name' => $u->name,
                'username' => $u->username,
                'email' => $u->email,
                'role' => $u->news_role,
                'role_label' => $u->role_label,
            ])->values()
            : collect();

        return [
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'username' => $user->username,
                'role' => $user->news_role,
                'role_label' => $user->role_label,
                'permissions' => $user->newsPermissions(),
                'allowed_classifications' => $allowedSec,
            ],
            'archives' => $archives,
            'categories' => $categories,
            'folders' => $folders,
            'loans' => $loans,
            'logs' => $logs,
            'users' => $users,
            'analytics' => $this->buildAnalytics($canRestricted, $allowedSec),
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
                'total_dokumen' => 0,
                'total_peliputan' => 0,
                'recent_added' => 0,
                'total_storage_bytes' => 0,
                'active_loans' => 0,
                'restricted_count' => 0,
                'growth_series' => [],
                'reporter_stats' => [],
                'production_stats' => [],
            ],
        ];
    }

    private function buildAnalytics(bool $canRestricted, ?array $allowedClassifications = null): array
    {
        $query = NewsArchive::query()->with('category');
        if ($allowedClassifications !== null) {
            $query->whereIn('security_classification', $allowedClassifications);
        }
        if (! $canRestricted) {
            $query->where('is_restricted', false);
        }
        $archives = $query->get();

        // Rentang 7 hari aktual (selaras dengan KPI 7 Hari Terakhir)
        $window = ArchivalCompliance::recentDateWindow(7);
        $growthLabels = [];
        $growthCounts = [];
        foreach ($window['dates'] as $day) {
            $growthLabels[] = $day['label'];
            $growthCounts[] = $archives->filter(fn (NewsArchive $a) => ($a->coverage_date?->format('Y-m-d') ?? $a->created_at?->format('Y-m-d')) <= $day['key'])->count();
        }

        // Statistik Kontribusi Reporter
        $reporterStats = $archives
            ->groupBy('reporter_name')
            ->map(fn ($items) => $items->count())
            ->sortDesc()
            ->take(6)
            ->toArray();

        // Statistik Produksi Berita per Bagian / Seksi
        $productionStats = [];
        foreach (NewsArchive::SECTIONS as $secKey => $secLabel) {
            $count = $archives->where('archive_section', $secKey)->count();
            if ($count > 0) {
                $productionStats[str_replace('Arsip ', '', $secLabel)] = $count;
            }
        }

        $retentionAttention = $archives->filter(function (NewsArchive $a): bool {
            $eval = ArchivalCompliance::evaluateRetention(
                $a->retention_until,
                $a->broadcast_date ?? $a->coverage_date ?? $a->created_at,
                (int) ($a->active_retention_years ?? 2),
                (int) ($a->inactive_retention_years ?? 3),
            );

            return $eval['needs_attention'];
        })->count();

        return [
            'total_video' => $archives->where('media_type', 'video')->count(),
            'total_audio' => $archives->where('media_type', 'audio')->count(),
            'total_foto' => $archives->where('media_type', 'foto')->count(),
            'total_dokumen' => $archives->where('media_type', 'dokumen')->count(),
            'total_peliputan' => $archives->count(),
            'recent_added' => $archives->filter(fn (NewsArchive $a) => $a->created_at && $a->created_at->gte(now()->subDays(7)))->count(),
            'total_storage_bytes' => (int) $archives->sum('file_size'),
            'active_loans' => NewsLoan::query()->where('status', 'dipinjam')->count(),
            'restricted_count' => NewsArchive::query()->where(function ($q): void {
                $q->where('is_restricted', true)->orWhere('security_classification', '!=', 'biasa');
            })->count(),
            'retention_attention_count' => $retentionAttention,
            'growth_series' => [
                'labels' => $growthLabels,
                'data' => $growthCounts,
                'range_label' => $window['range_label'],
            ],
            'reporter_stats' => $reporterStats,
            'production_stats' => $productionStats,
        ];
    }

    private function findOrCreateFolderForCategory(int $categoryId): ?int
    {
        $category = NewsCategory::find($categoryId);
        if (! $category) {
            return null;
        }

        $baseName = trim($category->name);
        $folderName = preg_match('/^paket\s+/i', $baseName) ? $baseName : ('Paket ' . $baseName);
        $folderPath = '/' . date('Y') . '/' . Str::slug($baseName);

        $existing = NewsFolder::query()
            ->whereRaw('LOWER(name) = ?', [Str::lower($folderName)])
            ->orWhereRaw('LOWER(name) = ?', [Str::lower($baseName)])
            ->orWhere('path', $folderPath)
            ->first();

        if ($existing) {
            return $existing->id;
        }

        $folder = NewsFolder::create([
            'name' => $folderName,
            'path' => $folderPath,
            'description' => 'Folder otomatis untuk ' . $folderName,
            'is_restricted' => false,
        ]);

        return $folder->id;
    }

    private function generateArchiveNumber(string $section): string
    {
        $prefix = match ($section) {
            'investigasi' => 'INV',
            'live_report' => 'LVR',
            'konferensi_pers' => 'KPR',
            'wawancara' => 'WWR',
            default => 'BRT',
        };
        $year = now()->format('Y');
        $seq = NewsArchive::query()->count() + 1;
        do {
            $code = sprintf('%s-%s-%04d', $prefix, $year, $seq);
            $seq++;
        } while (NewsArchive::query()->where('archive_number', $code)->exists());

        return $code;
    }

    private function logActivity(Request $request, string $action, string $targetType, string $targetLabel, string $details): void
    {
        $user = Auth::user();
        NewsActivityLog::create([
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
        return response()->json([
            'success' => false,
            'message' => $message,
        ], 403);
    }
}
