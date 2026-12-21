<?php

namespace App\Http\Controllers;

use App\Models\ArchiveAuditLog;
use App\Models\BroadcastProgram;
use App\Models\ProgramDocument;
use App\Models\ProgramEvaluation;
use App\Models\ProgramSchedule;
use App\Models\User;
use App\Support\ArchivalCompliance;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProgramEccController extends Controller
{
    public function index(): View
    {
        $isAuthenticated = Auth::check();
        $payload = $isAuthenticated ? $this->buildPayload(Auth::user()) : $this->emptyPayload();

        return view('program.index', [
            'isAuthenticated' => $isAuthenticated,
            'initialData' => $payload,
            'rolesList' => User::ROLES,
            'stagesList' => BroadcastProgram::STAGES,
            'categoriesList' => BroadcastProgram::CATEGORIES,
            'formatsList' => BroadcastProgram::FORMATS,
            'docCategoriesList' => ProgramDocument::CATEGORIES,
            'slotTypesList' => ProgramSchedule::SLOT_TYPES,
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

        return response()->json([
            'success' => true,
            'message' => 'Selamat datang, '.$user->name.' ('.$user->role_label.').',
            'csrf_token' => csrf_token(),
            'data' => $this->buildPayload($user),
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->json([
            'success' => true,
            'message' => 'Sesi Executive Command Center diakhiri.',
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

    public function storeProgram(Request $request): JsonResponse
    {
        if (! Auth::user()->canProgramAction('manage_planning')) {
            return $this->forbiddenResponse('Hak akses jabatan Anda tidak diizinkan menambah data program.');
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', Rule::in(BroadcastProgram::CATEGORIES)],
            'format_type' => ['required', Rule::in(BroadcastProgram::FORMATS)],
            'stage' => ['nullable', Rule::in(array_keys(BroadcastProgram::STAGES))],
            'priority' => ['nullable', Rule::in(BroadcastProgram::PRIORITIES)],
            'progress' => ['nullable', 'integer', 'min:0', 'max:100'],
            'producer_name' => ['required', 'string', 'max:120'],
            'editor_name' => ['nullable', 'string', 'max:120'],
            'team_lead_name' => ['nullable', 'string', 'max:120'],
            'studio_location' => ['nullable', 'string', 'max:180'],
            'duration_minutes' => ['nullable', 'integer', 'min:5', 'max:480'],
            'target_air_date' => ['nullable', 'date'],
            'production_date' => ['nullable', 'date'],
            'qc_status' => ['nullable', Rule::in(BroadcastProgram::QC_STATUSES)],
            'qc_notes' => ['nullable', 'string', 'max:2000'],
            'concept_notes' => ['nullable', 'string', 'max:3000'],
            'crew_notes' => ['nullable', 'string', 'max:2000'],
            'budget_estimate' => ['nullable', 'integer', 'min:0'],
            'classification_code' => ['nullable', 'string', 'max:40'],
            'copyright_license' => ['nullable', 'string', 'max:180'],
            'security_classification' => ['nullable', Rule::in(array_keys(ArchivalCompliance::SECURITY_CLASSIFICATIONS))],
            'active_retention_years' => ['nullable', 'integer', 'min:0', 'max:100'],
            'inactive_retention_years' => ['nullable', 'integer', 'min:0', 'max:100'],
            'retention_until' => ['nullable', 'date'],
            'final_disposition' => ['nullable', Rule::in(array_keys(ArchivalCompliance::FINAL_DISPOSITIONS))],
        ]);

        $securityClass = $validated['security_classification'] ?? 'biasa';
        if (! ArchivalCompliance::canAccess(Auth::user(), $securityClass, 'program')) {
            return $this->forbiddenResponse('Jabatan Anda tidak berwenang menetapkan klasifikasi keamanan '.(ArchivalCompliance::SECURITY_CLASSIFICATIONS[$securityClass] ?? $securityClass).'.');
        }

        $stage = $validated['stage'] ?? 'perencanaan';
        $defaultProgress = match ($stage) {
            'perencanaan' => 15,
            'pra_produksi' => 35,
            'produksi' => 60,
            'pasca_produksi' => 80,
            'siap_tayang' => 95,
            'tayang' => 100,
            default => 15,
        };

        $activeYears = (int) ($validated['active_retention_years'] ?? 2);
        $inactiveYears = (int) ($validated['inactive_retention_years'] ?? 3);
        $retentionUntil = $validated['retention_until'] ?? ArchivalCompliance::computeRetentionUntil(
            $validated['target_air_date'] ?? $validated['production_date'] ?? now()->format('Y-m-d'),
            $activeYears,
            $inactiveYears,
        );

        $program = BroadcastProgram::create([
            'code' => $this->generateProgramCode(),
            'classification_code' => ! empty($validated['classification_code']) ? trim($validated['classification_code']) : 'PR.01.01',
            'title' => $validated['title'],
            'category' => $validated['category'],
            'format_type' => $validated['format_type'],
            'stage' => $stage,
            'priority' => $validated['priority'] ?? 'normal',
            'progress' => $validated['progress'] ?? $defaultProgress,
            'producer_name' => $validated['producer_name'],
            'editor_name' => $validated['editor_name'] ?? null,
            'team_lead_name' => $validated['team_lead_name'] ?? 'Siti Rahma Pelupessy',
            'studio_location' => $validated['studio_location'] ?? 'Studio 1 TVRI Maluku',
            'copyright_license' => ! empty($validated['copyright_license']) ? $validated['copyright_license'] : 'Hak Cipta LPP TVRI Stasiun Maluku',
            'duration_minutes' => $validated['duration_minutes'] ?? 60,
            'target_air_date' => $validated['target_air_date'] ?? null,
            'production_date' => $validated['production_date'] ?? null,
            'qc_status' => $validated['qc_status'] ?? 'menunggu',
            'security_classification' => $securityClass,
            'active_retention_years' => $activeYears,
            'inactive_retention_years' => $inactiveYears,
            'retention_until' => $retentionUntil,
            'final_disposition' => $validated['final_disposition'] ?? 'permanen',
            'qc_notes' => $validated['qc_notes'] ?? null,
            'concept_notes' => $validated['concept_notes'] ?? null,
            'crew_notes' => $validated['crew_notes'] ?? null,
            'budget_estimate' => $validated['budget_estimate'] ?? 0,
            'created_by' => Auth::id(),
        ]);

        ArchiveAuditLog::record($request, 'program', 'TAMBAH_PROGRAM', 'BroadcastProgram', $program->id, $program->code, 'Menambahkan program "'.$program->title.'"', $securityClass);

        return response()->json([
            'success' => true,
            'message' => 'Program "'.$program->title.'" berhasil disimpan.',
            'program' => $program->loadCount(['schedules', 'documents', 'evaluations'])->toFrontendArray(),
            'analytics' => $this->buildAnalytics(),
        ], 201);
    }

    public function updateProgram(Request $request, BroadcastProgram $program): JsonResponse
    {
        $user = Auth::user();
        $isQcOnly = $request->boolean('qc_update_only');

        if ($isQcOnly) {
            if (! $user->canProgramAction('manage_qc')) {
                return $this->forbiddenResponse('Hanya Editor, Ketua Tim, Kabid Program, atau Super Admin yang dapat memperbarui QC.');
            }
        } elseif (! $user->canProgramAction('manage_planning') && ! $user->canProgramAction('manage_production') && ! $user->canProgramAction('manage_qc')) {
            return $this->forbiddenResponse('Hak akses jabatan Anda tidak diizinkan mengubah data program.');
        }

        $validated = $request->validate([
            'title' => ['sometimes', 'required', 'string', 'max:255'],
            'category' => ['sometimes', 'required', Rule::in(BroadcastProgram::CATEGORIES)],
            'format_type' => ['sometimes', 'required', Rule::in(BroadcastProgram::FORMATS)],
            'stage' => ['sometimes', 'required', Rule::in(array_keys(BroadcastProgram::STAGES))],
            'priority' => ['sometimes', 'required', Rule::in(BroadcastProgram::PRIORITIES)],
            'progress' => ['sometimes', 'integer', 'min:0', 'max:100'],
            'producer_name' => ['sometimes', 'required', 'string', 'max:120'],
            'editor_name' => ['nullable', 'string', 'max:120'],
            'team_lead_name' => ['nullable', 'string', 'max:120'],
            'studio_location' => ['nullable', 'string', 'max:180'],
            'duration_minutes' => ['sometimes', 'integer', 'min:5', 'max:480'],
            'target_air_date' => ['nullable', 'date'],
            'production_date' => ['nullable', 'date'],
            'qc_status' => ['sometimes', Rule::in(BroadcastProgram::QC_STATUSES)],
            'qc_notes' => ['nullable', 'string', 'max:2000'],
            'concept_notes' => ['nullable', 'string', 'max:3000'],
            'crew_notes' => ['nullable', 'string', 'max:2000'],
            'budget_estimate' => ['sometimes', 'integer', 'min:0'],
            'classification_code' => ['nullable', 'string', 'max:40'],
            'copyright_license' => ['nullable', 'string', 'max:180'],
            'security_classification' => ['nullable', Rule::in(array_keys(ArchivalCompliance::SECURITY_CLASSIFICATIONS))],
            'active_retention_years' => ['nullable', 'integer', 'min:0', 'max:100'],
            'inactive_retention_years' => ['nullable', 'integer', 'min:0', 'max:100'],
            'retention_until' => ['nullable', 'date'],
            'final_disposition' => ['nullable', Rule::in(array_keys(ArchivalCompliance::FINAL_DISPOSITIONS))],
        ]);

        if (isset($validated['security_classification']) && ! ArchivalCompliance::canAccess($user, $validated['security_classification'], 'program')) {
            return $this->forbiddenResponse('Jabatan Anda tidak berwenang menetapkan klasifikasi keamanan tersebut.');
        }

        if (isset($validated['qc_status']) && $validated['qc_status'] === 'lulus' && ! isset($validated['stage']) && $program->stage === 'pasca_produksi') {
            $validated['stage'] = 'siap_tayang';
            $validated['progress'] = max($program->progress, 95);
        }

        $program->update($validated);
        ArchiveAuditLog::record($request, 'program', 'EDIT_PROGRAM', 'BroadcastProgram', $program->id, $program->code, 'Memperbarui metadata program "'.$program->title.'"', $program->security_classification);

        return response()->json([
            'success' => true,
            'message' => 'Data program "'.$program->title.'" berhasil diperbarui.',
            'program' => $program->fresh()->loadCount(['schedules', 'documents', 'evaluations'])->toFrontendArray(),
            'analytics' => $this->buildAnalytics(),
        ]);
    }

    public function destroyProgram(BroadcastProgram $program): JsonResponse
    {
        if (! Auth::user()->canProgramAction('delete_records')) {
            return $this->forbiddenResponse('Hanya Ketua Tim, Kabid Program, atau Super Admin yang dapat menghapus program.');
        }

        $title = $program->title;
        $program->delete();

        return response()->json([
            'success' => true,
            'message' => 'Program "'.$title.'" berhasil dihapus.',
            'analytics' => $this->buildAnalytics(),
        ]);
    }

    public function storeSchedule(Request $request): JsonResponse
    {
        if (! Auth::user()->canProgramAction('manage_schedule')) {
            return $this->forbiddenResponse('Hanya Operator Penayangan, Ketua Tim, Kabid Program, atau Super Admin yang dapat mengatur jadwal.');
        }

        $validated = $request->validate([
            'broadcast_program_id' => ['nullable', 'exists:broadcast_programs,id'],
            'program_title' => ['required_without:broadcast_program_id', 'nullable', 'string', 'max:255'],
            'air_date' => ['required', 'date'],
            'start_time' => ['nullable', 'string', 'max:10'],
            'end_time' => ['nullable', 'string', 'max:10'],
            'channel' => ['nullable', 'string', 'max:80'],
            'slot_type' => ['nullable', Rule::in(ProgramSchedule::SLOT_TYPES)],
            'operator_name' => ['required', 'string', 'max:120'],
            'status' => ['required', Rule::in(array_keys(ProgramSchedule::STATUSES))],
            'link' => ['nullable', 'string', 'max:2048'],
            'notes' => ['nullable', 'string', 'max:5000'],
            'media_file' => ['nullable', 'file', 'max:102400'],
            'thumbnail_file' => ['nullable', 'image', 'max:8192'],
            'doc_type' => ['nullable', Rule::in(ProgramDocument::DOC_TYPES)],
            'category' => ['nullable', 'string', 'max:120'],
        ]);

        [$program, $wasCreated] = $this->resolveScheduleProgram($validated);

        $link = ! empty($validated['link']) ? trim($validated['link']) : null;
        $createdDoc = null;
        if ($request->hasFile('media_file')) {
            $uploaded = $request->file('media_file');
            $storedPath = $uploaded->store('program-documents', 'public');
            $filePath = '/storage/'.$storedPath;
            $createdDoc = ProgramDocument::create([
                'broadcast_program_id' => $program->id,
                'title' => $program->title,
                'doc_type' => $validated['doc_type'] ?? 'video',
                'category' => ! empty($validated['category']) ? trim($validated['category']) : ($program->category ?: 'Arsip Program'),
                'classification_code' => $program->classification_code ?: 'PR.02.01',
                'security_classification' => $program->security_classification ?: 'biasa',
                'file_path' => $filePath,
                'external_url' => $link,
                'file_name' => $uploaded->getClientOriginalName(),
                'file_size' => $uploaded->getSize() ?: 0,
                'mime_type' => $uploaded->getMimeType(),
                'file_checksum' => ArchivalCompliance::computeChecksum('public', $storedPath),
                'checksum_verified_at' => now(),
                'uploaded_by' => Auth::id(),
                'uploader_name' => $validated['operator_name'] ?: (Auth::user()?->name ?? 'Admin TVRI Maluku'),
                'notes' => $validated['notes'] ?? null,
            ]);
            if (! $link) {
                $link = $filePath;
            }
        }

        $schedule = ProgramSchedule::create([
            'broadcast_program_id' => $program->id,
            'air_date' => $validated['air_date'],
            'start_time' => ! empty($validated['start_time']) ? $validated['start_time'] : '19:00',
            'end_time' => ! empty($validated['end_time']) ? $validated['end_time'] : '20:00',
            'channel' => ! empty($validated['channel']) ? $validated['channel'] : 'TVRI Maluku HD',
            'slot_type' => ! empty($validated['slot_type']) ? $validated['slot_type'] : 'Prime Time',
            'operator_name' => $validated['operator_name'],
            'status' => $validated['status'],
            'link' => $link,
            'notes' => $validated['notes'] ?? null,
        ]);
        $schedule->load('program');

        if ($validated['status'] === 'selesai' && $schedule->program) {
            $schedule->program->update(['stage' => 'tayang', 'progress' => 100]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Arsip & jadwal penayangan program berhasil ditambahkan.',
            'schedule' => $schedule->toFrontendArray(),
            'created_program' => $wasCreated ? $program->fresh()->loadCount(['schedules', 'documents', 'evaluations'])->toFrontendArray() : null,
            'created_document' => $createdDoc ? $createdDoc->load('program')->toFrontendArray() : null,
            'analytics' => $this->buildAnalytics(),
        ], 201);
    }

    public function updateSchedule(Request $request, ProgramSchedule $schedule): JsonResponse
    {
        if (! Auth::user()->canProgramAction('manage_schedule')) {
            return $this->forbiddenResponse('Hak akses jabatan Anda tidak diizinkan mengubah jadwal penayangan.');
        }

        $validated = $request->validate([
            'broadcast_program_id' => ['nullable', 'exists:broadcast_programs,id'],
            'program_title' => ['nullable', 'string', 'max:255'],
            'air_date' => ['sometimes', 'date'],
            'start_time' => ['nullable', 'string', 'max:10'],
            'end_time' => ['nullable', 'string', 'max:10'],
            'channel' => ['nullable', 'string', 'max:80'],
            'slot_type' => ['nullable', Rule::in(ProgramSchedule::SLOT_TYPES)],
            'operator_name' => ['sometimes', 'string', 'max:120'],
            'status' => ['sometimes', Rule::in(array_keys(ProgramSchedule::STATUSES))],
            'link' => ['nullable', 'string', 'max:2048'],
            'notes' => ['nullable', 'string', 'max:5000'],
            'media_file' => ['nullable', 'file', 'max:102400'],
            'thumbnail_file' => ['nullable', 'image', 'max:8192'],
            'doc_type' => ['nullable', Rule::in(ProgramDocument::DOC_TYPES)],
            'category' => ['nullable', 'string', 'max:120'],
        ]);

        $createdProgram = null;
        $program = $schedule->program;
        if (! empty($validated['broadcast_program_id']) || ! empty($validated['program_title'])) {
            [$program, $wasCreated] = $this->resolveScheduleProgram($validated);
            $validated['broadcast_program_id'] = $program->id;
            if ($wasCreated) {
                $createdProgram = $program->fresh()->loadCount(['schedules', 'documents', 'evaluations'])->toFrontendArray();
            }
        }

        $createdDoc = null;
        if ($request->hasFile('media_file') && $program) {
            $uploaded = $request->file('media_file');
            $storedPath = $uploaded->store('program-documents', 'public');
            $filePath = '/storage/'.$storedPath;
            $createdDoc = ProgramDocument::create([
                'broadcast_program_id' => $program->id,
                'title' => $program->title,
                'doc_type' => $validated['doc_type'] ?? 'video',
                'category' => ! empty($validated['category']) ? trim($validated['category']) : ($program->category ?: 'Arsip Program'),
                'classification_code' => $program->classification_code ?: 'PR.02.01',
                'security_classification' => $program->security_classification ?: 'biasa',
                'file_path' => $filePath,
                'external_url' => ! empty($validated['link']) ? trim($validated['link']) : $schedule->link,
                'file_name' => $uploaded->getClientOriginalName(),
                'file_size' => $uploaded->getSize() ?: 0,
                'mime_type' => $uploaded->getMimeType(),
                'file_checksum' => ArchivalCompliance::computeChecksum('public', $storedPath),
                'checksum_verified_at' => now(),
                'uploaded_by' => Auth::id(),
                'uploader_name' => $validated['operator_name'] ?? $schedule->operator_name,
                'notes' => $validated['notes'] ?? $schedule->notes,
            ]);
            if (empty($validated['link'])) {
                $validated['link'] = $filePath;
            }
        }

        unset($validated['program_title'], $validated['media_file'], $validated['thumbnail_file'], $validated['doc_type'], $validated['category']);
        if (empty($validated['start_time'])) {
            unset($validated['start_time']);
        }
        if (empty($validated['end_time'])) {
            unset($validated['end_time']);
        }
        if (empty($validated['channel'])) {
            unset($validated['channel']);
        }
        if (empty($validated['slot_type'])) {
            unset($validated['slot_type']);
        }

        $schedule->update($validated);
        $schedule->load('program');

        if (($validated['status'] ?? null) === 'selesai' && $schedule->program) {
            $schedule->program->update(['stage' => 'tayang', 'progress' => 100]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Arsip & jadwal penayangan program berhasil diperbarui.',
            'schedule' => $schedule->fresh()->load('program')->toFrontendArray(),
            'created_program' => $createdProgram,
            'created_document' => $createdDoc ? $createdDoc->load('program')->toFrontendArray() : null,
            'analytics' => $this->buildAnalytics(),
        ]);
    }

    public function destroySchedule(ProgramSchedule $schedule): JsonResponse
    {
        if (! Auth::user()->canProgramAction('manage_schedule') && ! Auth::user()->canProgramAction('delete_records')) {
            return $this->forbiddenResponse('Hak akses jabatan Anda tidak diizinkan menghapus jadwal.');
        }

        $schedule->delete();

        return response()->json([
            'success' => true,
            'message' => 'Jadwal penayangan berhasil dihapus.',
            'analytics' => $this->buildAnalytics(),
        ]);
    }

    public function storeEvaluation(Request $request): JsonResponse
    {
        if (! Auth::user()->canProgramAction('manage_evaluation')) {
            return $this->forbiddenResponse('Hanya Kepala Bidang Program, Ketua Tim Program, atau Super Admin yang dapat menginput evaluasi.');
        }

        $validated = $request->validate([
            'broadcast_program_id' => ['required', 'exists:broadcast_programs,id'],
            'evaluated_at' => ['required', 'date'],
            'evaluator_name' => ['required', 'string', 'max:120'],
            'content_score' => ['required', 'integer', 'min:0', 'max:100'],
            'technical_score' => ['required', 'integer', 'min:0', 'max:100'],
            'audience_reach' => ['nullable', 'integer', 'min:0'],
            'rating_share' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'summary' => ['required', 'string', 'max:3000'],
            'recommendation' => ['nullable', 'string', 'max:2000'],
            'status' => ['required', Rule::in(ProgramEvaluation::STATUSES)],
        ]);

        $evaluation = ProgramEvaluation::create([
            'broadcast_program_id' => $validated['broadcast_program_id'],
            'evaluated_at' => $validated['evaluated_at'],
            'evaluator_name' => $validated['evaluator_name'],
            'content_score' => $validated['content_score'],
            'technical_score' => $validated['technical_score'],
            'audience_reach' => $validated['audience_reach'] ?? 0,
            'rating_share' => $validated['rating_share'] ?? 0,
            'summary' => $validated['summary'],
            'recommendation' => $validated['recommendation'] ?? null,
            'status' => $validated['status'],
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Evaluasi program berhasil disimpan.',
            'evaluation' => $evaluation->load('program')->toFrontendArray(),
            'analytics' => $this->buildAnalytics(),
        ], 201);
    }

    public function destroyEvaluation(ProgramEvaluation $evaluation): JsonResponse
    {
        if (! Auth::user()->canProgramAction('delete_records')) {
            return $this->forbiddenResponse('Hak akses jabatan Anda tidak diizinkan menghapus evaluasi.');
        }

        $evaluation->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data evaluasi berhasil dihapus.',
            'analytics' => $this->buildAnalytics(),
        ]);
    }

    public function storeDocument(Request $request): JsonResponse
    {
        if (! Auth::user()->canProgramAction('upload_document')) {
            return $this->forbiddenResponse('Hak akses jabatan Anda tidak diizinkan mengunggah dokumen.');
        }

        $validated = $request->validate([
            'broadcast_program_id' => ['nullable', 'exists:broadcast_programs,id'],
            'title' => ['required', 'string', 'max:255'],
            'doc_type' => ['required', Rule::in(ProgramDocument::DOC_TYPES)],
            'category' => ['nullable', 'string', 'max:120'],
            'classification_code' => ['nullable', 'string', 'max:40'],
            'security_classification' => ['nullable', Rule::in(array_keys(ArchivalCompliance::SECURITY_CLASSIFICATIONS))],
            'active_retention_years' => ['nullable', 'integer', 'min:0', 'max:100'],
            'inactive_retention_years' => ['nullable', 'integer', 'min:0', 'max:100'],
            'retention_until' => ['nullable', 'date'],
            'final_disposition' => ['nullable', Rule::in(array_keys(ArchivalCompliance::FINAL_DISPOSITIONS))],
            'copyright_license' => ['nullable', 'string', 'max:180'],
            'responsible_person' => ['nullable', 'string', 'max:120'],
            'external_url' => ['nullable', 'url', 'max:2048'],
            'file' => ['nullable', 'file', 'max:102400'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);

        $securityClass = $validated['security_classification'] ?? 'biasa';
        if (! ArchivalCompliance::canAccess(Auth::user(), $securityClass, 'program')) {
            return $this->forbiddenResponse('Jabatan Anda tidak berwenang mengunggah dokumen berklasifikasi '.(ArchivalCompliance::SECURITY_CLASSIFICATIONS[$securityClass] ?? $securityClass).'.');
        }

        if (! $request->hasFile('file') && empty($validated['external_url'])) {
            return response()->json([
                'success' => false,
                'message' => 'Harap unggah file (foto/video/dokumen) atau masukkan tautan dokumen.',
            ], 422);
        }

        $filePath = null;
        $fileName = null;
        $fileSize = 0;
        $mimeType = null;
        $fileChecksum = null;

        if ($request->hasFile('file')) {
            $uploaded = $request->file('file');
            $storedPath = $uploaded->store('program-documents', 'public');
            $filePath = '/storage/'.$storedPath;
            $fileName = $uploaded->getClientOriginalName();
            $fileSize = $uploaded->getSize() ?: 0;
            $mimeType = $uploaded->getMimeType();
            $fileChecksum = ArchivalCompliance::computeChecksum('public', $storedPath);
        } else {
            $fileName = basename(parse_url($validated['external_url'], PHP_URL_PATH) ?: 'tautan-dokumen');
        }

        $activeYears = (int) ($validated['active_retention_years'] ?? 2);
        $inactiveYears = (int) ($validated['inactive_retention_years'] ?? 3);
        $retentionUntil = $validated['retention_until'] ?? ArchivalCompliance::computeRetentionUntil(now()->format('Y-m-d'), $activeYears, $inactiveYears);

        $user = Auth::user();
        $categoryValue = ! empty($validated['category']) ? trim($validated['category']) : 'Arsip Program';
        $uploaderName = ! empty($validated['responsible_person']) ? trim($validated['responsible_person']) : $user->name;
        $document = ProgramDocument::create([
            'broadcast_program_id' => $validated['broadcast_program_id'] ?? null,
            'title' => $validated['title'],
            'doc_type' => $validated['doc_type'],
            'category' => $categoryValue,
            'classification_code' => ! empty($validated['classification_code']) ? trim($validated['classification_code']) : 'PR.02.01',
            'security_classification' => $securityClass,
            'active_retention_years' => $activeYears,
            'inactive_retention_years' => $inactiveYears,
            'retention_until' => $retentionUntil,
            'final_disposition' => $validated['final_disposition'] ?? 'permanen',
            'copyright_license' => ! empty($validated['copyright_license']) ? $validated['copyright_license'] : 'Hak Cipta LPP TVRI Stasiun Maluku',
            'file_path' => $filePath,
            'external_url' => $validated['external_url'] ?? null,
            'file_name' => $fileName,
            'file_size' => $fileSize,
            'mime_type' => $mimeType,
            'file_checksum' => $fileChecksum,
            'checksum_verified_at' => $fileChecksum ? now() : null,
            'uploaded_by' => $user->id,
            'uploader_name' => $uploaderName,
            'notes' => $validated['notes'] ?? null,
        ]);

        ArchiveAuditLog::record($request, 'program', 'UPLOAD_DOKUMEN', 'ProgramDocument', $document->id, $document->title, 'Mengunggah dokumen program "'.$document->title.'"', $securityClass);

        return response()->json([
            'success' => true,
            'message' => 'Dokumen / media "'.$document->title.'" berhasil diunggah.',
            'document' => $document->load('program')->toFrontendArray(),
            'analytics' => $this->buildAnalytics(),
        ], 201);
    }

    public function updateDocument(Request $request, ProgramDocument $document): JsonResponse
    {
        $user = Auth::user();
        if (! $user->canProgramAction('upload_document') && ! $user->canProgramAction('delete_records') && $document->uploaded_by !== $user->id) {
            return $this->forbiddenResponse('Anda tidak memiliki izin untuk mengubah dokumen ini.');
        }

        $validated = $request->validate([
            'broadcast_program_id' => ['nullable', 'exists:broadcast_programs,id'],
            'title' => ['required', 'string', 'max:255'],
            'doc_type' => ['required', Rule::in(ProgramDocument::DOC_TYPES)],
            'category' => ['required', 'string', 'max:120'],
            'external_url' => ['nullable', 'url', 'max:2048'],
            'file' => ['nullable', 'file', 'max:102400'],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);

        $updateData = [
            'broadcast_program_id' => $validated['broadcast_program_id'] ?? null,
            'title' => $validated['title'],
            'doc_type' => $validated['doc_type'],
            'category' => $validated['category'],
            'external_url' => $validated['external_url'] ?? null,
            'notes' => $validated['notes'] ?? null,
        ];

        if ($request->hasFile('file')) {
            if ($document->file_path && str_starts_with($document->file_path, '/storage/program-documents/')) {
                Storage::disk('public')->delete(ltrim(substr($document->file_path, strlen('/storage/')), '/'));
            }
            $uploaded = $request->file('file');
            $storedPath = $uploaded->store('program-documents', 'public');
            $updateData['file_path'] = '/storage/' . $storedPath;
            $updateData['file_name'] = $uploaded->getClientOriginalName();
            $updateData['file_size'] = $uploaded->getSize() ?: 0;
            $updateData['mime_type'] = $uploaded->getMimeType();
            $updateData['file_checksum'] = ArchivalCompliance::computeChecksum('public', $storedPath);
        }

        $document->update($updateData);

        return response()->json([
            'success' => true,
            'message' => 'Dokumen / media "' . $document->title . '" berhasil diperbarui.',
            'document' => $document->fresh()->load('program')->toFrontendArray(),
            'analytics' => $this->buildAnalytics(),
        ]);
    }

    public function verifyDocumentIntegrity(Request $request, ProgramDocument $document): JsonResponse
    {
        $secClass = $document->security_classification ?: 'biasa';
        if (! ArchivalCompliance::canAccess(Auth::user(), $secClass, 'program')) {
            return $this->forbiddenResponse('Akses ditolak untuk memverifikasi integritas dokumen ini.');
        }

        $relativePath = ($document->file_path && str_starts_with($document->file_path, '/storage/'))
            ? ltrim(substr($document->file_path, strlen('/storage/')), '/')
            : null;

        $verification = ArchivalCompliance::verifyIntegrity('public', $relativePath, $document->file_checksum);

        if ($verification['status'] === 'generated' && $verification['actual']) {
            $document->update([
                'file_checksum' => $verification['actual'],
                'checksum_verified_at' => now(),
            ]);
        } elseif ($verification['matched']) {
            $document->update(['checksum_verified_at' => now()]);
        }

        ArchiveAuditLog::record($request, 'program', 'VERIFIKASI_CHECKSUM', 'ProgramDocument', $document->id, $document->title, $verification['label'], $secClass);

        $auditLogs = ArchiveAuditLog::query()
            ->where('module', 'program')
            ->where('target_type', 'ProgramDocument')
            ->where('target_id', $document->id)
            ->latest('id')
            ->take(15)
            ->get()
            ->map
            ->toFrontendArray()
            ->values();

        return response()->json([
            'success' => true,
            'verification' => $verification,
            'document' => $document->fresh()->load('program')->toFrontendArray(),
            'audit_logs' => $auditLogs,
        ]);
    }

    public function destroyDocument(ProgramDocument $document): JsonResponse
    {
        $user = Auth::user();
        if (! $user->canProgramAction('delete_records') && $document->uploaded_by !== $user->id) {
            return $this->forbiddenResponse('Anda tidak memiliki izin untuk menghapus dokumen ini.');
        }

        if ($document->file_path && str_starts_with($document->file_path, '/storage/program-documents/')) {
            $relative = ltrim(substr($document->file_path, strlen('/storage/')), '/');
            Storage::disk('public')->delete($relative);
        }

        $document->delete();

        return response()->json([
            'success' => true,
            'message' => 'Dokumen berhasil dihapus dari arsip program.',
            'analytics' => $this->buildAnalytics(),
        ]);
    }

    public function exportPdfReport(Request $request): View
    {
        $stageFilter = $request->query('stage', 'all');
        $categoryFilter = $request->query('category', 'all');
        $allowedSec = ArchivalCompliance::allowedClassifications(Auth::user(), 'program');

        $query = BroadcastProgram::query()
            ->whereIn('security_classification', $allowedSec)
            ->withCount(['schedules', 'documents', 'evaluations'])
            ->latest('id');

        if ($stageFilter !== 'all' && array_key_exists($stageFilter, BroadcastProgram::STAGES)) {
            $query->where('stage', $stageFilter);
        }

        if ($categoryFilter !== 'all' && in_array($categoryFilter, BroadcastProgram::CATEGORIES, true)) {
            $query->where('category', $categoryFilter);
        }

        $programs = $query->get();
        $schedules = ProgramSchedule::query()->with('program')->orderBy('air_date')->orderBy('start_time')->get();
        $evaluations = ProgramEvaluation::query()->with('program')->latest('evaluated_at')->get();
        $documents = ProgramDocument::query()->with('program')->latest('id')->get();

        return view('program.report-pdf', [
            'generatedAt' => now()->format('d F Y, H:i').' WIT',
            'generatedBy' => Auth::user()?->name ?? 'Admin TVRI Maluku',
            'generatedRole' => Auth::user()?->role_label ?? 'Super Admin',
            'stageFilter' => $stageFilter,
            'categoryFilter' => $categoryFilter,
            'analytics' => $this->buildAnalytics(),
            'programs' => $programs,
            'schedules' => $schedules,
            'evaluations' => $evaluations,
            'documents' => $documents,
            'stagesList' => BroadcastProgram::STAGES,
        ]);
    }

    private function buildPayload(User $user): array
    {
        $allowedSec = ArchivalCompliance::allowedClassifications($user, 'program');

        $programs = BroadcastProgram::query()
            ->whereIn('security_classification', $allowedSec)
            ->withCount(['schedules', 'documents', 'evaluations'])
            ->latest('id')
            ->get()
            ->map
            ->toFrontendArray()
            ->values();

        $schedules = ProgramSchedule::query()
            ->with('program')
            ->orderBy('air_date')
            ->orderBy('start_time')
            ->get()
            ->map
            ->toFrontendArray()
            ->values();

        $evaluations = ProgramEvaluation::query()
            ->with('program')
            ->latest('evaluated_at')
            ->get()
            ->map
            ->toFrontendArray()
            ->values();

        $documents = ProgramDocument::query()
            ->whereIn('security_classification', $allowedSec)
            ->with('program')
            ->latest('id')
            ->get()
            ->map
            ->toFrontendArray()
            ->values();

        $auditLogs = ArchiveAuditLog::query()
            ->where('module', 'program')
            ->latest('id')
            ->take(30)
            ->get()
            ->map
            ->toFrontendArray()
            ->values();

        return [
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'username' => $user->username,
                'role' => $user->role ?: 'super_admin',
                'role_label' => $user->role_label,
                'permissions' => $user->programPermissions(),
                'allowed_classifications' => $allowedSec,
            ],
            'programs' => $programs,
            'schedules' => $schedules,
            'evaluations' => $evaluations,
            'documents' => $documents,
            'audit_logs' => $auditLogs,
            'analytics' => $this->buildAnalytics($allowedSec),
        ];
    }

    private function emptyPayload(): array
    {
        return [
            'user' => null,
            'programs' => [],
            'schedules' => [],
            'evaluations' => [],
            'documents' => [],
            'analytics' => [
                'total_programs' => 0,
                'in_production' => 0,
                'qc_passed' => 0,
                'aired_count' => 0,
                'avg_progress' => 0,
                'avg_evaluation_score' => 0,
                'total_reach' => 0,
                'total_documents' => 0,
                'total_video' => 0,
                'total_foto' => 0,
                'total_dokumen' => 0,
                'total_arsip_program' => 0,
                'recent_added' => 0,
                'total_storage_bytes' => 0,
                'stage_counts' => [],
                'category_counts' => [],
                'production_stats' => [],
                'doc_type_counts' => [],
                'growth_series' => ['labels' => [], 'data' => [], 'range_label' => 'Database Real-time'],
                'contributor_stats' => [],
            ],
        ];
    }

    private function buildAnalytics(?array $allowedClassifications = null): array
    {
        $progQuery = BroadcastProgram::query();
        $docQuery = ProgramDocument::query();
        if ($allowedClassifications !== null) {
            $progQuery->whereIn('security_classification', $allowedClassifications);
            $docQuery->whereIn('security_classification', $allowedClassifications);
        }
        $programs = $progQuery->get();
        $evaluations = ProgramEvaluation::query()->get();
        $documents = $docQuery->get();

        $stageCounts = [];
        foreach (array_keys(BroadcastProgram::STAGES) as $stageKey) {
            $stageCounts[$stageKey] = $programs->where('stage', $stageKey)->count();
        }

        $categoryCounts = [];
        foreach (BroadcastProgram::CATEGORIES as $cat) {
            $categoryCounts[$cat] = $programs->where('category', $cat)->count();
        }

        $docTypeCounts = [];
        foreach (ProgramDocument::DOC_TYPES as $type) {
            $docTypeCounts[$type] = $documents->where('doc_type', $type)->count();
        }

        $avgEval = $evaluations->count() > 0
            ? round($evaluations->avg(fn (ProgramEvaluation $e) => ($e->content_score + $e->technical_score) / 2), 1)
            : 0;

        // Rentang 7 hari aktual untuk Grafik Pertumbuhan Arsip Program
        $window = ArchivalCompliance::recentDateWindow(7);
        $growthLabels = [];
        $growthCounts = [];
        foreach ($window['dates'] as $day) {
            $growthLabels[] = $day['label'];
            $progCount = $programs->filter(fn (BroadcastProgram $p) => ($p->created_at?->format('Y-m-d') ?? $p->target_air_date?->format('Y-m-d') ?? '9999-12-31') <= $day['key'])->count();
            $docCount = $documents->filter(fn (ProgramDocument $d) => ($d->created_at?->format('Y-m-d') ?? '9999-12-31') <= $day['key'])->count();
            $growthCounts[] = $progCount + $docCount;
        }

        // Statistik Produksi Program per Kategori (non-zero, atau fallback semua kategori)
        $productionStats = array_filter($categoryCounts, fn ($c) => $c > 0);
        if (empty($productionStats)) {
            $productionStats = $categoryCounts;
        }

        // Statistik Kontribusi Produser & Tim Program
        $contributorMap = [];
        foreach ($programs as $p) {
            $name = trim((string) ($p->producer_name ?: 'Tim Program TVRI Maluku'));
            $contributorMap[$name] = ($contributorMap[$name] ?? 0) + 1;
        }
        foreach ($documents as $d) {
            $name = trim((string) ($d->uploader_name ?: 'Tim Program TVRI Maluku'));
            $contributorMap[$name] = ($contributorMap[$name] ?? 0) + 1;
        }
        arsort($contributorMap);
        $contributorStats = array_slice($contributorMap, 0, 6, true);

        $cutoff = now()->subDays(7);
        $recentAdded = $programs->filter(fn (BroadcastProgram $p) => $p->created_at && $p->created_at->gte($cutoff))->count()
            + $documents->filter(fn (ProgramDocument $d) => $d->created_at && $d->created_at->gte($cutoff))->count();

        return [
            'total_programs' => $programs->count(),
            'in_production' => $programs->whereIn('stage', ['pra_produksi', 'produksi', 'pasca_produksi'])->count(),
            'qc_passed' => $programs->where('qc_status', 'lulus')->count(),
            'aired_count' => $programs->where('stage', 'tayang')->count(),
            'avg_progress' => $programs->count() > 0 ? round($programs->avg('progress')) : 0,
            'avg_evaluation_score' => $avgEval,
            'total_reach' => (int) $evaluations->sum('audience_reach'),
            'total_documents' => $documents->count(),
            'total_video' => $documents->where('doc_type', 'video')->count(),
            'total_foto' => $documents->where('doc_type', 'foto')->count(),
            'total_dokumen' => $documents->where('doc_type', 'dokumen')->count(),
            'total_arsip_program' => $programs->count() + $documents->count(),
            'recent_added' => $recentAdded,
            'total_storage_bytes' => (int) $documents->sum('file_size'),
            'stage_counts' => $stageCounts,
            'category_counts' => $categoryCounts,
            'production_stats' => $productionStats,
            'doc_type_counts' => $docTypeCounts,
            'growth_series' => [
                'labels' => $growthLabels,
                'data' => $growthCounts,
                'range_label' => $window['range_label'],
            ],
            'contributor_stats' => $contributorStats,
        ];
    }

    private function resolveScheduleProgram(array $validated): array
    {
        if (! empty($validated['broadcast_program_id'])) {
            return [BroadcastProgram::findOrFail($validated['broadcast_program_id']), false];
        }

        $rawTitle = trim((string) ($validated['program_title'] ?? ''));

        if (preg_match('/^\[([^\]]+)\]\s*(.*)$/', $rawTitle, $m)) {
            $byCode = BroadcastProgram::where('code', trim($m[1]))->first();
            if ($byCode) {
                return [$byCode, false];
            }
            $rawTitle = trim($m[2]) !== '' ? trim($m[2]) : $rawTitle;
        }

        $existing = BroadcastProgram::whereRaw('LOWER(title) = ?', [mb_strtolower($rawTitle)])->first();
        if ($existing) {
            return [$existing, false];
        }

        $newProgram = BroadcastProgram::create([
            'code' => $this->generateProgramCode(),
            'title' => $rawTitle,
            'category' => 'Full Tayangan',
            'format_type' => 'Live',
            'stage' => ($validated['status'] ?? '') === 'selesai' ? 'tayang' : 'siap_tayang',
            'priority' => 'normal',
            'progress' => ($validated['status'] ?? '') === 'selesai' ? 100 : 95,
            'producer_name' => Auth::user()?->name ?? 'Tim Program TVRI Maluku',
            'studio_location' => 'Studio TVRI Maluku',
            'duration_minutes' => 60,
            'target_air_date' => $validated['air_date'] ?? now()->format('Y-m-d'),
            'qc_status' => 'lulus',
            'created_by' => Auth::id(),
        ]);

        return [$newProgram, true];
    }

    private function generateProgramCode(): string
    {
        $year = now()->format('Y');
        $counter = BroadcastProgram::query()->count() + 1;

        do {
            $code = sprintf('PRG-%s-%03d', $year, $counter);
            $counter++;
        } while (BroadcastProgram::query()->where('code', $code)->exists());

        return $code;
    }

    private function forbiddenResponse(string $message): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => $message,
        ], 403);
    }
}
