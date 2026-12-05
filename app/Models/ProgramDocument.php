<?php

namespace App\Models;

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
        'file_path',
        'external_url',
        'file_name',
        'file_size',
        'mime_type',
        'uploaded_by',
        'uploader_name',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'file_size' => 'integer',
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

        return [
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
        ];
    }
}
