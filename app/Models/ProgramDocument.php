<?php

namespace App\Models;

use App\Support\ArchivalCompliance;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProgramDocument extends Model
{
    public const DOC_TYPES = ['dokumen', 'foto', 'video'];

    public const CATEGORIES = [
        'Naskah / Rundown',
        'Dokumentasi Produksi',
        'Master Video / Promo',
        'Laporan QC',
        'Laporan Evaluasi',
        'Dokumen Perencanaan',
    ];

    protected $fillable = [
        'broadcast_program_id',
        'title',
        'doc_type',
        'category',
        'classification_code',
        'security_classification',
        'active_retention_years',
        'inactive_retention_years',
        'retention_until',
        'final_disposition',
        'copyright_license',
        'file_path',
        'external_url',
        'file_name',
        'file_size',
        'mime_type',
        'file_checksum',
        'checksum_verified_at',
        'uploaded_by',
        'uploader_name',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'file_size' => 'integer',
            'active_retention_years' => 'integer',
            'inactive_retention_years' => 'integer',
            'retention_until' => 'date:Y-m-d',
            'checksum_verified_at' => 'datetime',
        ];
    }

    public function program(): BelongsTo
    {
        return $this->belongsTo(BroadcastProgram::class, 'broadcast_program_id');
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function toFrontendArray(): array
    {
        $filePath = $this->file_path;
        if ($filePath && str_starts_with($filePath, '/storage/')) {
            $filePath = rtrim((string) request()->getBaseUrl(), '/') . $filePath;
        }

        $compliance = ArchivalCompliance::metadataPayload($this, $this->created_at, 'PR.02');

        return array_merge([
            'id' => $this->id,
            'broadcast_program_id' => $this->broadcast_program_id,
            'program_code' => $this->program?->code,
            'program_title' => $this->program?->title ?? 'Umum / Bidang Program',
            'title' => $this->title,
            'doc_type' => $this->doc_type,
            'category' => $this->category,
            'file_path' => $filePath,
            'external_url' => $this->external_url,
            'url' => $filePath ?: $this->external_url,
            'file_name' => $this->file_name,
            'file_size' => $this->file_size,
            'mime_type' => $this->mime_type,
            'uploader_name' => $this->uploader_name,
            'notes' => $this->notes,
            'created_at' => $this->created_at?->format('Y-m-d H:i'),
        ], $compliance, [
            'responsible_person' => $this->uploader_name,
        ]);
    }
}
