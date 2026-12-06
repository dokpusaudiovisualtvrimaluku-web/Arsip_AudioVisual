<?php

namespace App\Models;

use App\Support\ArchivalCompliance;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProgramPackage extends Model
{
    public const PACKAGE_TYPES = [
        'Paket Siaran',
        'Paket Produksi',
        'Paket Episode',
        'Paket Khusus',
        'Paket Master',
    ];

    public const STATUSES = [
        'tersedia' => 'Tersedia di Arsip',
        'siap_tayang' => 'Siap Tayang',
        'sudah_tayang' => 'Sudah Tayang',
        'revisi' => 'Perlu Revisi',
    ];

    public const FILE_FORMATS = [
        'MP4 / HD 1080p',
        'MXF / Broadcast Master',
        'MOV / ProRes',
        'Audio WAV / MP3',
        'Dokumen PDF / Paket Naskah',
        'Paket Multi-Media',
    ];

    protected $fillable = [
        'package_code',
        'broadcast_program_id',
        'program_package_name_id',
        'package_name',
        'title',
        'category',
        'package_type',
        'episode_info',
        'duration',
        'production_date',
        'broadcast_date',
        'producer_name',
        'editor_name',
        'format_file',
        'status',
        'file_path',
        'external_url',
        'file_name',
        'file_size',
        'mime_type',
        'classification_code',
        'security_classification',
        'active_retention_years',
        'inactive_retention_years',
        'retention_until',
        'final_disposition',
        'copyright_license',
        'file_checksum',
        'checksum_verified_at',
        'created_by',
        'creator_name',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'production_date' => 'date:Y-m-d',
            'broadcast_date' => 'date:Y-m-d',
            'retention_until' => 'date:Y-m-d',
            'file_size' => 'integer',
            'active_retention_years' => 'integer',
            'inactive_retention_years' => 'integer',
            'checksum_verified_at' => 'datetime',
        ];
    }

    public function program(): BelongsTo
    {
        return $this->belongsTo(BroadcastProgram::class, 'broadcast_program_id');
    }

    public function packageName(): BelongsTo
    {
        return $this->belongsTo(ProgramPackageName::class, 'program_package_name_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * @return array<string, mixed>
     */
    public function toFrontendArray(): array
    {
        $compliance = ArchivalCompliance::metadataPayload(
            $this,
            $this->broadcast_date ?? $this->production_date ?? $this->created_at,
            'PR.03',
        );

        return array_merge([
            'id' => $this->id,
            'package_code' => $this->package_code,
            'broadcast_program_id' => $this->broadcast_program_id,
            'program_package_name_id' => $this->program_package_name_id,
            'package_name' => $this->packageName?->name ?? $this->package_name,
            'package_color' => $this->packageName?->color ?? '#0b3b75',
            'program_code' => $this->program?->code,
            'program_title' => $this->program?->title ?? 'Paket Mandiri Bidang Program',
            'title' => $this->title,
            'category' => $this->category,
            'package_type' => $this->package_type,
            'episode_info' => $this->episode_info,
            'duration' => $this->duration,
            'production_date' => $this->production_date?->format('Y-m-d'),
            'broadcast_date' => $this->broadcast_date?->format('Y-m-d'),
            'producer_name' => $this->producer_name,
            'editor_name' => $this->editor_name,
            'format_file' => $this->format_file,
            'status' => $this->status,
            'status_label' => self::STATUSES[$this->status] ?? $this->status,
            'file_path' => $this->file_path,
            'external_url' => $this->external_url,
            'url' => $this->file_path ?: $this->external_url,
            'file_name' => $this->file_name,
            'file_size' => $this->file_size,
            'mime_type' => $this->mime_type,
            'creator_name' => $this->creator_name,
            'notes' => $this->notes,
            'created_at' => $this->created_at?->format('Y-m-d H:i'),
        ], $compliance, [
            'responsible_person' => $this->producer_name,
        ]);
    }
}
