<?php

namespace App\Http\Controllers;

use App\Models\KmbActivityLog;
use App\Models\KmbArchive;
use App\Models\KmbCategory;
use App\Models\KmbFolder;
use App\Models\KmbLoan;
use App\Models\User;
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

class KmbArchiveController extends Controller
{
    public function index(): View
    {
        $isAuthenticated = Auth::check();
        $payload = $isAuthenticated ? $this->buildPayload(Auth::user()) : $this->emptyPayload();

        return view('kmb.index', [
            'isAuthenticated' => $isAuthenticated,
            'initialData' => $payload,
            'kmbRoles' => User::KMB_ROLES,
            'mediaTypes' => KmbArchive::MEDIA_TYPES,
            'sectionsList' => KmbArchive::SECTIONS,
            'statusesList' => KmbArchive::STATUSES,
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

        $this->logActivity($request, 'LOGIN_KMB', 'User', $user->username, 'Masuk ke KMB Digital Audio Visual Archive sebagai ' . $user->role_label);

        return response()->json([
            'success' => true,
            'message' => 'Selamat datang, ' . $user->name . ' (' . $user->role_label . ').',
            'csrf_token' => csrf_token(),
            'data' => $this->buildPayload($user),
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        if (Auth::check()) {
            $this->logActivity($request, 'LOGOUT_KMB', 'User', Auth::user()->username, 'Keluar dari KMB Digital Archive.');
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->json([
            'success' => true,
            'message' => 'Anda telah keluar dari KMB Digital Archive.',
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

    public function streamPrivateMedia(KmbArchive $kmbArchive): BinaryFileResponse|JsonResponse
    {
        if (! $kmbArchive->media_path || ! Storage::disk('local')->exists($kmbArchive->media_path)) {
            return response()->json(['success' => false, 'message' => 'File media tidak ditemukan di penyimpanan privat.'], 404);
        }

        $fullPath = Storage::disk('local')->path($kmbArchive->media_path);

        return response()->file($fullPath, [
            'Content-Type' => $kmbArchive->mime_type ?: 'application/octet-stream',
            'Content-Disposition' => 'inline; filename="' . ($kmbArchive->original_filename ?: basename($fullPath)) . '"',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function storeArchive(Request $request): JsonResponse
    {
        $user = Auth::user();
        if (! $user->canKmbAction('upload_archive')) {
            return $this->forbiddenResponse('Jabatan Anda tidak diizinkan mengunggah arsip KMB.');
        }

        $rawExternalUrl = trim((string) $request->input('external_media_url', ''));
        if ($rawExternalUrl !== '' && ! preg_match('#^https?://#i', $rawExternalUrl)) {
            $rawExternalUrl = 'https://' . ltrim($rawExternalUrl, '/');
        }
        $request->merge([
            'external_media_url' => $rawExternalUrl !== '' ? $rawExternalUrl : null,
        ]);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'kmb_category_id' => ['nullable', 'exists:kmb_categories,id'],
            'kmb_folder_id' => ['nullable', 'exists:kmb_folders,id'],
            'media_type' => ['required', Rule::in(array_keys(KmbArchive::MEDIA_TYPES))],
            'archive_section' => ['required', Rule::in(array_keys(KmbArchive::SECTIONS))],
            'platform_target' => ['nullable', 'string', 'max:120'],
            'activity_date' => ['nullable', 'date'],
            'production_date' => ['nullable', 'date'],
            'publish_date' => ['nullable', 'date'],
            'producer_name' => ['required', 'string', 'max:120'],
            'production_team' => ['nullable', 'string', 'max:120'],
            'cameraman_name' => ['nullable', 'string', 'max:120'],
            'editor_name' => ['nullable', 'string', 'max:120'],
            'source_person' => ['nullable', 'string', 'max:180'],
            'location' => ['nullable', 'string', 'max:180'],
            'media_duration' => ['nullable', 'string', 'max:30'],
            'file_format' => ['nullable', 'string', 'max:30'],
            'description' => ['required', 'string', 'max:4000'],
            'keywords' => ['nullable', 'string', 'max:1000'],
            'status' => ['nullable', Rule::in(array_keys(KmbArchive::STATUSES))],
            'thumbnail_url' => ['nullable', 'string', 'max:2048'],
            'external_media_url' => ['nullable', 'string', 'max:2048'],
            'media_file' => ['nullable', 'file', 'max:102400'],
            'thumbnail_file' => ['nullable', 'image', 'max:4096'],
        ]);

        if ($user->kmb_role === 'kamerawan_kmb' && ! in_array($validated['media_type'], ['video', 'foto'], true)) {
            return $this->forbiddenResponse('Jabatan Kamerawan KMB hanya diizinkan mengunggah arsip Video dan Foto dokumentasi.');
        }

        $mediaPath = null;
        $fileSize = 0;
        $origName = null;
        $mimeType = null;
        $fileFormat = ! empty($validated['file_format'])
            ? strtoupper($validated['file_format'])
            : match ($validated['media_type']) {
                'video' => 'MP4',
                'audio' => 'MP3',
                'foto' => 'JPG',
                default => 'PDF',
            };

        if ($request->hasFile('media_file')) {
            $file = $request->file('media_file');
            $mediaPath = $file->store('kmb-archives/' . date('Y/m'), 'local');
            $fileSize = $file->getSize() ?: 0;
            $origName = $file->getClientOriginalName();
            $mimeType = $file->getMimeType();
            $ext = strtoupper($file->getClientOriginalExtension());
            if ($ext !== '') {
                $fileFormat = $ext;
            }
        }

        $thumbnailUrl = $validated['thumbnail_url'] ?? null;
        if ($request->hasFile('thumbnail_file')) {
            $thumbStored = $request->file('thumbnail_file')->store('kmb-thumbnails', 'public');
            $thumbnailUrl = '/storage/' . $thumbStored;
        }

        $folderId = $validated['kmb_folder_id'] ?? null;
        if (! $folderId && ! empty($validated['kmb_category_id'])) {
            $folderId = $this->findOrCreateKmbFolderForCategory((int) $validated['kmb_category_id']);
        }

        $archive = KmbArchive::create([
            'archive_number' => $this->generateArchiveNumber($validated['archive_section']),
            'title' => $validated['title'],
            'kmb_category_id' => $validated['kmb_category_id'] ?? null,
            'kmb_folder_id' => $folderId,
            'media_type' => $validated['media_type'],
            'archive_section' => $validated['archive_section'],
            'platform_target' => ! empty($validated['platform_target']) ? $validated['platform_target'] : 'Multi-Platform Digital',
            'activity_date' => $validated['activity_date'] ?? now()->format('Y-m-d'),
            'production_date' => $validated['production_date'] ?? null,
            'publish_date' => $validated['publish_date'] ?? null,
            'producer_name' => $validated['producer_name'],
            'production_team' => ! empty($validated['production_team']) ? $validated['production_team'] : 'Tim Produksi KMB',
            'cameraman_name' => $validated['cameraman_name'] ?? null,
            'editor_name' => $validated['editor_name'] ?? null,
            'source_person' => $validated['source_person'] ?? null,
            'location' => $validated['location'] ?? null,
            'media_duration' => $validated['media_duration'] ?? ($validated['media_type'] === 'foto' || $validated['media_type'] === 'dokumen' ? '-' : '00:00'),
            'file_format' => $fileFormat,
            'file_size' => $fileSize,
            'description' => $validated['description'],
            'keywords' => $validated['keywords'] ?? null,
            'status' => $validated['status'] ?? 'tersedia',
            'thumbnail_url' => $thumbnailUrl,
            'media_path' => $mediaPath,
            'external_media_url' => $validated['external_media_url'] ?? null,
            'original_filename' => $origName,
            'mime_type' => $mimeType,
            'uploaded_by' => $user->id,
        ]);

        $this->logActivity($request, 'UPLOAD_KMB', 'KmbArchive', $archive->archive_number, 'Mengunggah arsip KMB "' . $archive->title . '"');

        return response()->json([
            'success' => true,
            'message' => 'Arsip KMB ' . $archive->archive_number . ' berhasil disimpan.',
            'data' => $this->buildPayload($user),
        ], 201);
    }

    public function updateArchive(Request $request, KmbArchive $kmbArchive): JsonResponse
    {
        $user = Auth::user();
        if (! $user->canKmbAction('upload_archive') && ! $user->canKmbAction('delete_archive') && $kmbArchive->uploaded_by !== $user->id) {
            return $this->forbiddenResponse('Anda tidak memiliki izin mengubah arsip KMB ini.');
        }

        $rawExternalUrl = trim((string) $request->input('external_media_url', ''));
        if ($rawExternalUrl !== '' && ! preg_match('#^https?://#i', $rawExternalUrl)) {
            $rawExternalUrl = 'https://' . ltrim($rawExternalUrl, '/');
        }
        if ($request->has('external_media_url')) {
            $request->merge(['external_media_url' => $rawExternalUrl !== '' ? $rawExternalUrl : null]);
        }

        $validated = $request->validate([
            'title' => ['sometimes', 'required', 'string', 'max:255'],
            'kmb_category_id' => ['nullable', 'exists:kmb_categories,id'],
            'kmb_folder_id' => ['nullable', 'exists:kmb_folders,id'],
            'media_type' => ['sometimes', Rule::in(array_keys(KmbArchive::MEDIA_TYPES))],
            'archive_section' => ['sometimes', Rule::in(array_keys(KmbArchive::SECTIONS))],
            'platform_target' => ['nullable', 'string', 'max:120'],
            'activity_date' => ['nullable', 'date'],
            'production_date' => ['nullable', 'date'],
            'publish_date' => ['nullable', 'date'],
            'producer_name' => ['sometimes', 'required', 'string', 'max:120'],
            'production_team' => ['nullable', 'string', 'max:120'],
            'cameraman_name' => ['nullable', 'string', 'max:120'],
            'editor_name' => ['nullable', 'string', 'max:120'],
            'source_person' => ['nullable', 'string', 'max:180'],
            'location' => ['nullable', 'string', 'max:180'],
            'media_duration' => ['nullable', 'string', 'max:30'],
            'file_format' => ['nullable', 'string', 'max:30'],
            'description' => ['sometimes', 'required', 'string', 'max:4000'],
            'keywords' => ['nullable', 'string', 'max:1000'],
            'status' => ['sometimes', Rule::in(array_keys(KmbArchive::STATUSES))],
            'thumbnail_url' => ['nullable', 'string', 'max:2048'],
            'external_media_url' => ['nullable', 'string', 'max:2048'],
            'media_file' => ['nullable', 'file', 'max:102400'],
            'thumbnail_file' => ['nullable', 'image', 'max:4096'],
        ]);

        unset($validated['media_file'], $validated['thumbnail_file']);

        if ($request->hasFile('media_file')) {
            if ($kmbArchive->media_path && Storage::disk('local')->exists($kmbArchive->media_path)) {
                Storage::disk('local')->delete($kmbArchive->media_path);
            }
            $file = $request->file('media_file');
            $validated['media_path'] = $file->store('kmb-archives/' . date('Y/m'), 'local');
            $validated['file_size'] = $file->getSize() ?: 0;
            $validated['original_filename'] = $file->getClientOriginalName();
            $validated['mime_type'] = $file->getMimeType();
            $ext = strtoupper($file->getClientOriginalExtension());
            if ($ext !== '') {
                $validated['file_format'] = $ext;
            }
        }

        if ($request->hasFile('thumbnail_file')) {
            if ($kmbArchive->thumbnail_url && str_starts_with($kmbArchive->thumbnail_url, '/storage/kmb-thumbnails/')) {
                Storage::disk('public')->delete(ltrim(substr($kmbArchive->thumbnail_url, strlen('/storage/')), '/'));
            }
            $thumbStored = $request->file('thumbnail_file')->store('kmb-thumbnails', 'public');
            $validated['thumbnail_url'] = '/storage/' . $thumbStored;
        }

        if (empty($validated['kmb_folder_id']) && ! empty($validated['kmb_category_id'])) {
            $validated['kmb_folder_id'] = $this->findOrCreateKmbFolderForCategory((int) $validated['kmb_category_id']);
        }

        $kmbArchive->update($validated);

        $this->logActivity($request, 'EDIT_KMB', 'KmbArchive', $kmbArchive->archive_number, 'Memperbarui arsip KMB "' . $kmbArchive->title . '"');

        return response()->json([
            'success' => true,
            'message' => 'Arsip KMB ' . $kmbArchive->archive_number . ' berhasil diperbarui.',
            'data' => $this->buildPayload($user),
        ]);
    }

    public function destroyArchive(Request $request, KmbArchive $kmbArchive): JsonResponse
    {
        $user = Auth::user();
        if (! $user->canKmbAction('delete_archive') && $kmbArchive->uploaded_by !== $user->id) {
            return $this->forbiddenResponse('Anda tidak memiliki izin menghapus arsip KMB ini.');
        }

        $num = $kmbArchive->archive_number;
        $title = $kmbArchive->title;
        if ($kmbArchive->media_path && Storage::disk('local')->exists($kmbArchive->media_path)) {
            Storage::disk('local')->delete($kmbArchive->media_path);
        }

        if ($kmbArchive->thumbnail_url && str_starts_with($kmbArchive->thumbnail_url, '/storage/kmb-thumbnails/')) {
            Storage::disk('public')->delete(ltrim(substr($kmbArchive->thumbnail_url, strlen('/storage/')), '/'));
        }

        $kmbArchive->delete();

        $this->logActivity($request, 'HAPUS_KMB', 'KmbArchive', $num, 'Menghapus arsip KMB "' . $title . '"');

        return response()->json([
            'success' => true,
            'message' => 'Arsip KMB ' . $num . ' berhasil dihapus.',
            'data' => $this->buildPayload($user),
        ]);
    }

    public function storeCategory(Request $request): JsonResponse
    {
        $user = Auth::user();
        if (! $user->canKmbAction('manage_categories')) {
            return $this->forbiddenResponse('Anda tidak memiliki izin mengelola kategori arsip KMB.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120', 'unique:kmb_categories,name'],
            'color' => ['nullable', 'string', 'max:20'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        $cat = KmbCategory::create([
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']) . '-' . random_int(10, 99),
            'color' => $validated['color'] ?: '#0b1f3a',
            'description' => $validated['description'] ?? null,
        ]);

        $this->findOrCreateKmbFolderForCategory($cat->id);

        $this->logActivity($request, 'TAMBAH_KATEGORI_KMB', 'KmbCategory', $cat->name, 'Menambahkan kategori arsip KMB.');

        return response()->json([
            'success' => true,
            'message' => 'Kategori KMB "' . $cat->name . '" berhasil ditambahkan.',
            'data' => $this->buildPayload($user),
        ], 201);
    }

    public function destroyCategory(Request $request, KmbCategory $kmbCategory): JsonResponse
    {
        $user = Auth::user();
        if (! $user->canKmbAction('manage_categories')) {
            return $this->forbiddenResponse('Anda tidak memiliki izin menghapus kategori KMB.');
        }

        $name = $kmbCategory->name;
        $kmbCategory->delete();
        $this->logActivity($request, 'HAPUS_KATEGORI_KMB', 'KmbCategory', $name, 'Menghapus kategori KMB.');

        return response()->json([
            'success' => true,
            'message' => 'Kategori "' . $name . '" berhasil dihapus.',
            'data' => $this->buildPayload($user),
        ]);
    }

    public function storeFolder(Request $request): JsonResponse
    {
        $user = Auth::user();
        if (! $user->canKmbAction('manage_folders')) {
            return $this->forbiddenResponse('Anda tidak memiliki izin membuat folder arsip KMB.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        $path = '/kmb/' . date('Y') . '/' . Str::slug($validated['name']);
        if (KmbFolder::where('path', $path)->exists()) {
            $path .= '-' . random_int(10, 99);
        }

        $folder = KmbFolder::create([
            'name' => $validated['name'],
            'path' => $path,
            'description' => $validated['description'] ?? null,
            'created_by' => $user->id,
        ]);

        $this->logActivity($request, 'BUAT_FOLDER_KMB', 'KmbFolder', $folder->path, 'Membuat folder KMB "' . $folder->name . '"');

        return response()->json([
            'success' => true,
            'message' => 'Folder "' . $folder->name . '" berhasil dibuat.',
            'data' => $this->buildPayload($user),
        ], 201);
    }

    public function storeLoan(Request $request): JsonResponse
    {
        $user = Auth::user();
        if (! $user->canKmbAction('manage_loans')) {
            return $this->forbiddenResponse('Hanya Kepala Bidang KMB, Koordinator, Petugas Dokumentasi, atau Super Admin yang dapat mencatat peminjaman.');
        }

        $validated = $request->validate([
            'kmb_archive_id' => ['required', 'exists:kmb_archives,id'],
            'borrower_name' => ['required', 'string', 'max:120'],
            'borrower_unit' => ['required', 'string', 'max:120'],
            'purpose' => ['required', 'string', 'max:500'],
            'borrowed_at' => ['required', 'date'],
            'due_date' => ['required', 'date', 'after_or_equal:borrowed_at'],
        ]);

        $archive = KmbArchive::findOrFail($validated['kmb_archive_id']);
        $code = sprintf('PKM-%s-%03d', date('Y'), KmbLoan::query()->count() + 1);
        while (KmbLoan::where('loan_code', $code)->exists()) {
            $code = sprintf('PKM-%s-%03d', date('Y'), random_int(100, 999));
        }

        $loan = KmbLoan::create([
            'loan_code' => $code,
            'kmb_archive_id' => $archive->id,
            'borrower_name' => $validated['borrower_name'],
            'borrower_unit' => $validated['borrower_unit'],
            'purpose' => $validated['purpose'],
            'borrowed_at' => $validated['borrowed_at'],
            'due_date' => $validated['due_date'],
            'status' => 'dipinjam',
            'handled_by' => $user->id,
        ]);

        $archive->update(['status' => 'dipinjam']);
        $this->logActivity($request, 'PEMINJAMAN_KMB', 'KmbLoan', $loan->loan_code, 'Peminjaman ' . $archive->archive_number . ' oleh ' . $loan->borrower_name);

        return response()->json([
            'success' => true,
            'message' => 'Peminjaman ' . $loan->loan_code . ' berhasil dicatat.',
            'data' => $this->buildPayload($user),
        ], 201);
    }

    public function returnLoan(Request $request, KmbLoan $kmbLoan): JsonResponse
    {
        $user = Auth::user();
        if (! $user->canKmbAction('manage_loans')) {
            return $this->forbiddenResponse('Anda tidak memiliki izin mencatat pengembalian arsip KMB.');
        }

        $validated = $request->validate([
            'returned_at' => ['required', 'date'],
            'return_condition' => ['required', 'string', 'max:120'],
            'return_notes' => ['nullable', 'string', 'max:500'],
        ]);

        $kmbLoan->update([
            'returned_at' => $validated['returned_at'],
            'return_condition' => $validated['return_condition'],
            'return_notes' => $validated['return_notes'] ?? null,
            'status' => 'dikembalikan',
            'handled_by' => $user->id,
        ]);

        $kmbLoan->archive?->update(['status' => 'tersedia']);
        $this->logActivity($request, 'PENGEMBALIAN_KMB', 'KmbLoan', $kmbLoan->loan_code, 'Pengembalian arsip KMB - Kondisi: ' . $validated['return_condition']);

        return response()->json([
            'success' => true,
            'message' => 'Pengembalian ' . $kmbLoan->loan_code . ' berhasil dicatat.',
            'data' => $this->buildPayload($user),
        ]);
    }

    public function storeUser(Request $request): JsonResponse
    {
        $admin = Auth::user();
        if (! $admin->canKmbAction('manage_users')) {
            return $this->forbiddenResponse('Hanya Super Admin yang dapat mengelola pengguna KMB.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'username' => ['required', 'string', 'max:60', 'unique:users,username'],
            'email' => ['required', 'email', 'max:180', 'unique:users,email'],
            'role' => ['required', Rule::in(array_keys(User::KMB_ROLES))],
            'password' => ['required', 'string', 'min:6'],
        ]);

        $newUser = User::create([
            'name' => $validated['name'],
            'username' => $validated['username'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'jabatan' => User::KMB_ROLES[$validated['role']],
            'password' => Hash::make($validated['password']),
            'email_verified_at' => now(),
        ]);

        $this->logActivity($request, 'TAMBAH_USER_KMB', 'User', $newUser->username, 'Menambah pengguna KMB ' . $newUser->name);

        return response()->json([
            'success' => true,
            'message' => 'Pengguna KMB ' . $newUser->name . ' berhasil ditambahkan.',
            'data' => $this->buildPayload($admin),
        ], 201);
    }

    public function exportPdfReport(Request $request): View
    {
        $mediaFilter = $request->query('media_type', 'all');
        $sectionFilter = $request->query('section', 'all');

        $query = KmbArchive::query()->with(['category', 'folder'])->latest('id');
        if ($mediaFilter !== 'all' && array_key_exists($mediaFilter, KmbArchive::MEDIA_TYPES)) {
            $query->where('media_type', $mediaFilter);
        }
        if ($sectionFilter !== 'all' && array_key_exists($sectionFilter, KmbArchive::SECTIONS)) {
            $query->where('archive_section', $sectionFilter);
        }

        return view('kmb.report-pdf', [
            'generatedAt' => now()->format('d F Y, H:i') . ' WIT',
            'generatedBy' => Auth::user()?->name ?? 'Admin TVRI Maluku',
            'generatedRole' => Auth::user()?->role_label ?? 'Super Admin',
            'mediaFilter' => $mediaFilter,
            'sectionFilter' => $sectionFilter,
            'analytics' => $this->buildAnalytics(),
            'archives' => $query->get(),
            'loans' => KmbLoan::query()->with('archive')->latest('id')->get(),
        ]);
    }

    public function exportBackup(Request $request): StreamedResponse|JsonResponse
    {
        $user = Auth::user();
        if (! $user->canKmbAction('backup_data')) {
            return $this->forbiddenResponse('Hanya Super Admin, Kepala Bidang KMB, atau Petugas Dokumentasi yang dapat mengunduh backup.');
        }

        $this->logActivity($request, 'BACKUP_KMB', 'System', 'kmb-backup.json', 'Mengunduh snapshot backup arsip KMB.');

        $snapshot = [
            'system' => 'ARSIP AUDIO VISUAL BIDANG UNIT KERJA KMB TVRI MALUKU',
            'exported_at' => now()->toIso8601String(),
            'exported_by' => $user->name . ' (' . $user->role_label . ')',
            'categories' => KmbCategory::all(),
            'folders' => KmbFolder::all(),
            'archives' => KmbArchive::all(),
            'loans' => KmbLoan::all(),
            'activity_logs' => KmbActivityLog::latest('id')->take(200)->get(),
        ];

        return response()->streamDownload(function () use ($snapshot) {
            echo json_encode($snapshot, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        }, 'backup-arsip-kmb-tvri-maluku-' . now()->format('Ymd-His') . '.json', [
            'Content-Type' => 'application/json',
        ]);
    }

    private function buildPayload(User $user): array
    {
        $archives = KmbArchive::query()->with(['category', 'folder'])->latest('id')->get()->map->toFrontendArray()->values();
        $categories = KmbCategory::query()->withCount('archives')->orderBy('name')->get()->map->toFrontendArray()->values();
        $folders = KmbFolder::query()->withCount('archives')->orderBy('path')->get()->map->toFrontendArray()->values();
        $loans = KmbLoan::query()->with('archive')->latest('id')->get()->map->toFrontendArray()->values();
        $logs = KmbActivityLog::query()->latest('id')->take(30)->get()->map->toFrontendArray()->values();

        $users = $user->canKmbAction('manage_users')
            ? User::query()->whereIn('role', array_keys(User::KMB_ROLES))->orderBy('id')->get()->map(fn (User $u) => [
                'id' => $u->id,
                'name' => $u->name,
                'username' => $u->username,
                'email' => $u->email,
                'role' => $u->kmb_role,
                'role_label' => $u->role_label,
            ])->values()
            : collect();

        return [
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'username' => $user->username,
                'role' => $user->kmb_role,
                'role_label' => $user->role_label,
                'permissions' => $user->kmbPermissions(),
            ],
            'archives' => $archives,
            'categories' => $categories,
            'folders' => $folders,
            'loans' => $loans,
            'logs' => $logs,
            'users' => $users,
            'analytics' => $this->buildAnalytics(),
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
                'total_produksi' => 0,
                'recent_added' => 0,
                'total_storage_bytes' => 0,
                'active_loans' => 0,
                'growth_series' => ['labels' => [], 'data' => []],
                'team_stats' => [],
                'activity_stats' => [],
            ],
        ];
    }

    private function buildAnalytics(): array
    {
        $archives = KmbArchive::query()->get();

        $growthLabels = [];
        $growthData = [];
        for ($i = 5; $i >= 0; $i--) {
            $d = now()->subDays($i);
            $key = $d->format('Y-m-d');
            $growthLabels[] = $d->format('d M');
            $growthData[] = $archives->filter(fn (KmbArchive $a) => ($a->activity_date?->format('Y-m-d') ?? $a->created_at?->format('Y-m-d')) <= $key)->count();
        }

        $teamStats = $archives
            ->groupBy(fn (KmbArchive $a) => $a->production_team ?: $a->producer_name)
            ->map(fn ($items) => $items->count())
            ->sortDesc()
            ->take(6)
            ->toArray();

        $activityStats = [];
        foreach (KmbArchive::SECTIONS as $secKey => $secLabel) {
            $cnt = $archives->where('archive_section', $secKey)->count();
            if ($cnt > 0) {
                $activityStats[str_replace('Arsip ', '', $secLabel)] = $cnt;
            }
        }

        return [
            'total_video' => $archives->where('media_type', 'video')->count(),
            'total_audio' => $archives->where('media_type', 'audio')->count(),
            'total_foto' => $archives->where('media_type', 'foto')->count(),
            'total_dokumen' => $archives->where('media_type', 'dokumen')->count(),
            'total_produksi' => $archives->count(),
            'recent_added' => $archives->filter(fn (KmbArchive $a) => $a->created_at && $a->created_at->gte(now()->subDays(7)))->count(),
            'total_storage_bytes' => (int) $archives->sum('file_size'),
            'active_loans' => KmbLoan::query()->where('status', 'dipinjam')->count(),
            'growth_series' => ['labels' => $growthLabels, 'data' => $growthData],
            'team_stats' => $teamStats,
            'activity_stats' => $activityStats,
        ];
    }

    private function findOrCreateKmbFolderForCategory(int $categoryId): ?int
    {
        $category = KmbCategory::find($categoryId);
        if (! $category) {
            return null;
        }
        $baseName = trim($category->name);
        $folderName = preg_match('/^paket\s+/i', $baseName) ? $baseName : ('Paket ' . $baseName);
        $folderPath = '/kmb/' . date('Y') . '/' . Str::slug($baseName);

        $existing = KmbFolder::query()
            ->whereRaw('LOWER(name) = ?', [Str::lower($folderName)])
            ->orWhereRaw('LOWER(name) = ?', [Str::lower($baseName)])
            ->orWhere('path', $folderPath)
            ->first();

        if ($existing) {
            return $existing->id;
        }

        return KmbFolder::create([
            'name' => $folderName,
            'path' => $folderPath,
            'description' => 'Folder otomatis untuk ' . $folderName,
        ])->id;
    }

    private function generateArchiveNumber(string $section): string
    {
        $prefix = match ($section) {
            'live_production' => 'KLV',
            'dokumenter' => 'KDK',
            'wawancara' => 'KWW',
            default => 'KMB',
        };
        $year = now()->format('Y');
        $seq = KmbArchive::query()->count() + 1;
        do {
            $code = sprintf('%s-%s-%04d', $prefix, $year, $seq);
            $seq++;
        } while (KmbArchive::query()->where('archive_number', $code)->exists());

        return $code;
    }

    private function logActivity(Request $request, string $action, string $targetType, string $targetLabel, string $details): void
    {
        $user = Auth::user();
        KmbActivityLog::create([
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
