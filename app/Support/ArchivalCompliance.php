<?php

namespace App\Support;

use App\Models\User;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class ArchivalCompliance
{
    /**
     * Klasifikasi Keamanan & Akses Arsip Dinamis (Perdir TVRI No. 3 Tahun 2022).
     *
     * @var array<string, string>
     */
    public const SECURITY_CLASSIFICATIONS = [
        'biasa' => 'Biasa / Terbuka',
        'terbatas' => 'Terbatas',
        'rahasia' => 'Rahasia',
        'sangat_rahasia' => 'Sangat Rahasia',
    ];

    /**
     * Nasib Akhir Arsip sesuai UU No. 43/2009, PP No. 28/2012 & JRA Perdir TVRI No. 5/2022.
     *
     * @var array<string, string>
     */
    public const FINAL_DISPOSITIONS = [
        'permanen' => 'Permanen',
        'musnah' => 'Musnah',
        'dinilai_kembali' => 'Dinilai Kembali',
    ];

    /**
     * Singkatan bulan Bahasa Indonesia untuk label grafik dan laporan.
     *
     * @var array<int, string>
     */
    private const ID_SHORT_MONTHS = [
        1 => 'Jan',
        2 => 'Feb',
        3 => 'Mar',
        4 => 'Apr',
        5 => 'Mei',
        6 => 'Jun',
        7 => 'Jul',
        8 => 'Agu',
        9 => 'Sep',
        10 => 'Okt',
        11 => 'Nov',
        12 => 'Des',
    ];

    /**
     * Hitung SHA-256 checksum dari file yang tersimpan pada disk Laravel.
     */
    public static function computeChecksum(string $disk, ?string $path): ?string
    {
        if (! $path || ! Storage::disk($disk)->exists($path)) {
            return null;
        }

        $fullPath = Storage::disk($disk)->path($path);
        if (! is_file($fullPath) || ! is_readable($fullPath)) {
            return null;
        }

        $hash = hash_file('sha256', $fullPath);

        return $hash !== false ? $hash : null;
    }

    /**
     * Verifikasi keutuhan file terhadap SHA-256 checksum tersimpan.
     *
     * @return array{status: string, label: string, expected: ?string, actual: ?string, matched: bool}
     */
    public static function verifyIntegrity(string $disk, ?string $path, ?string $expectedChecksum): array
    {
        if (! $path) {
            return [
                'status' => 'external_only',
                'label' => 'Tautan Eksternal (Tanpa File Lokal)',
                'expected' => $expectedChecksum,
                'actual' => null,
                'matched' => false,
            ];
        }

        if (! Storage::disk($disk)->exists($path)) {
            return [
                'status' => 'missing',
                'label' => 'File Tidak Ditemukan di Storage',
                'expected' => $expectedChecksum,
                'actual' => null,
                'matched' => false,
            ];
        }

        $actual = self::computeChecksum($disk, $path);
        if (! $expectedChecksum) {
            return [
                'status' => 'generated',
                'label' => 'Checksum SHA-256 Dihitung & Disimpan',
                'expected' => $actual,
                'actual' => $actual,
                'matched' => $actual !== null,
            ];
        }

        $matched = $actual !== null && hash_equals(strtolower($expectedChecksum), strtolower($actual));

        return [
            'status' => $matched ? 'verified' : 'corrupted',
            'label' => $matched ? 'Utuh & Terverifikasi (SHA-256 Cocok)' : 'Peringatan: Hash File Berubah / Tidak Cocok',
            'expected' => $expectedChecksum,
            'actual' => $actual,
            'matched' => $matched,
        ];
    }

    /**
     * Hitung tanggal jatuh tempo retensi berdasarkan tanggal acuan + masa aktif + inaktif.
     */
    public static function computeRetentionUntil(?string $referenceDate, int $activeYears, int $inactiveYears): string
    {
        $base = $referenceDate ? Carbon::parse($referenceDate) : now();
        $totalYears = max(1, $activeYears + $inactiveYears);

        return $base->copy()->addYears($totalYears)->format('Y-m-d');
    }

    /**
     * Evaluasi fase retensi JRA (Aktif, Inaktif, atau Jatuh Tempo Penyusutan).
     *
     * @return array{phase: string, label: string, badge: string, days_remaining: ?int, needs_attention: bool, retention_until: ?string}
     */
    public static function evaluateRetention(
        ?CarbonInterface $retentionUntil,
        ?CarbonInterface $referenceDate,
        int $activeYears = 2,
        int $inactiveYears = 3,
    ): array {
        $base = $referenceDate ?? now();
        $until = $retentionUntil ?? $base->copy()->addYears(max(1, $activeYears + $inactiveYears));
        $activeEnd = $base->copy()->addYears(max(0, $activeYears));
        $today = now()->startOfDay();
        $daysRemaining = (int) $today->diffInDays($until->copy()->startOfDay(), false);

        if ($daysRemaining <= 0) {
            return [
                'phase' => 'jatuh_tempo',
                'label' => 'Jatuh Tempo Penyusutan',
                'badge' => 'danger',
                'days_remaining' => $daysRemaining,
                'needs_attention' => true,
                'retention_until' => $until->format('Y-m-d'),
            ];
        }

        if ($daysRemaining <= 90) {
            return [
                'phase' => 'menjelang_penyusutan',
                'label' => 'Menjelang Penyusutan ('.$daysRemaining.' hari)',
                'badge' => 'warning',
                'days_remaining' => $daysRemaining,
                'needs_attention' => true,
                'retention_until' => $until->format('Y-m-d'),
            ];
        }

        if ($today->gt($activeEnd->copy()->startOfDay())) {
            return [
                'phase' => 'inaktif',
                'label' => 'Retensi Inaktif',
                'badge' => 'info',
                'days_remaining' => $daysRemaining,
                'needs_attention' => false,
                'retention_until' => $until->format('Y-m-d'),
            ];
        }

        return [
            'phase' => 'aktif',
            'label' => 'Retensi Aktif',
            'badge' => 'success',
            'days_remaining' => $daysRemaining,
            'needs_attention' => false,
            'retention_until' => $until->format('Y-m-d'),
        ];
    }

    /**
     * Tentukan tingkat klasifikasi keamanan yang boleh diakses pengguna berdasarkan jabatan.
     *
     * @return list<string>
     */
    public static function allowedClassifications(?User $user, string $module = 'dokpus'): array
    {
        if (! $user) {
            return ['biasa'];
        }

        $role = $user->role ?: 'super_admin';

        if ($role === 'super_admin') {
            return array_keys(self::SECURITY_CLASSIFICATIONS);
        }

        $secretRoles = match ($module) {
            'berita' => ['kepala_berita'],
            'kmb' => ['kabid_kmb'],
            'promo' => ['kabid_promo'],
            'program' => ['kabid_program'],
            default => ['kepala_berita', 'kabid_kmb', 'kabid_promo', 'kabid_program'],
        };

        if (in_array($role, $secretRoles, true)) {
            return ['biasa', 'terbatas', 'rahasia', 'sangat_rahasia'];
        }

        $restrictedRoles = match ($module) {
            'berita' => ['admin_redaksi', 'admin_arsip', 'koordinator_liputan'],
            'kmb' => ['koordinator_kmb', 'dokumentasi_kmb'],
            'promo' => ['koordinator_promo', 'dokumentasi_promo'],
            'program' => ['ketua_tim'],
            default => ['admin_redaksi', 'admin_arsip', 'koordinator_kmb', 'dokumentasi_kmb', 'koordinator_promo', 'dokumentasi_promo', 'ketua_tim'],
        };

        if (in_array($role, $restrictedRoles, true)) {
            return ['biasa', 'terbatas'];
        }

        return ['biasa'];
    }

    /**
     * Cek apakah pengguna berhak mengakses arsip dengan klasifikasi keamanan tertentu.
     */
    public static function canAccess(?User $user, ?string $classification, string $module = 'dokpus'): bool
    {
        $level = $classification ?: 'biasa';

        return in_array($level, self::allowedClassifications($user, $module), true);
    }

    /**
     * Bangun metadata standar UU Kearsipan & Perdir TVRI untuk respons frontend.
     *
     * @return array<string, mixed>
     */
    public static function metadataPayload(Model $record, ?CarbonInterface $referenceDate = null, string $defaultCode = 'AV.01'): array
    {
        $sec = (string) ($record->getAttribute('security_classification') ?: 'biasa');
        $disp = (string) ($record->getAttribute('final_disposition') ?: 'dinilai_kembali');
        $activeYears = (int) ($record->getAttribute('active_retention_years') ?? 2);
        $inactiveYears = (int) ($record->getAttribute('inactive_retention_years') ?? 3);

        $retentionAttr = $record->getAttribute('retention_until');
        $retentionDate = $retentionAttr instanceof CarbonInterface
            ? $retentionAttr
            : ($retentionAttr ? Carbon::parse((string) $retentionAttr) : null);

        $refDate = $referenceDate ?? ($record->getAttribute('created_at') instanceof CarbonInterface ? $record->getAttribute('created_at') : now());
        $retentionEval = self::evaluateRetention($retentionDate, $refDate, $activeYears, $inactiveYears);
        $checksum = $record->getAttribute('file_checksum');
        $verifiedAt = $record->getAttribute('checksum_verified_at');

        return [
            'classification_code' => $record->getAttribute('classification_code') ?: $defaultCode,
            'security_classification' => $sec,
            'security_classification_label' => self::SECURITY_CLASSIFICATIONS[$sec] ?? $sec,
            'active_retention_years' => $activeYears,
            'inactive_retention_years' => $inactiveYears,
            'retention_until' => $retentionEval['retention_until'],
            'retention_phase' => $retentionEval['phase'],
            'retention_phase_label' => $retentionEval['label'],
            'retention_badge' => $retentionEval['badge'],
            'retention_days_remaining' => $retentionEval['days_remaining'],
            'retention_needs_attention' => $retentionEval['needs_attention'],
            'final_disposition' => $disp,
            'final_disposition_label' => self::FINAL_DISPOSITIONS[$disp] ?? $disp,
            'copyright_license' => $record->getAttribute('copyright_license') ?: 'Hak Cipta LPP TVRI Stasiun Maluku',
            'responsible_person' => $record->getAttribute('responsible_person'),
            'file_checksum' => $checksum,
            'file_checksum_short' => $checksum ? substr((string) $checksum, 0, 16).'...' : null,
            'checksum_verified_at' => $verifiedAt instanceof CarbonInterface ? $verifiedAt->format('Y-m-d H:i') : null,
        ];
    }

    /**
     * Format tanggal singkat Bahasa Indonesia (contoh: 05 Des).
     */
    public static function formatShortDateId(CarbonInterface $date): string
    {
        $month = self::ID_SHORT_MONTHS[(int) $date->format('n')] ?? $date->format('M');

        return $date->format('d').' '.$month;
    }

    /**
     * Bangun sumbu tanggal aktual 7 hari terakhir (selaras dengan KPI 7 hari).
     *
     * @return array{dates: list<array{key: string, label: string}>, range_label: string}
     */
    public static function recentDateWindow(int $days = 7): array
    {
        $dates = [];
        $count = max(1, $days);
        $start = now()->subDays($count - 1);
        $end = now();

        for ($i = $count - 1; $i >= 0; $i--) {
            $d = now()->subDays($i);
            $dates[] = [
                'key' => $d->format('Y-m-d'),
                'label' => self::formatShortDateId($d),
            ];
        }

        $rangeLabel = sprintf(
            '%d Hari Terakhir (%s – %s %s)',
            $count,
            self::formatShortDateId($start),
            self::formatShortDateId($end),
            $end->format('Y'),
        );

        return [
            'dates' => $dates,
            'range_label' => $rangeLabel,
        ];
    }
}
