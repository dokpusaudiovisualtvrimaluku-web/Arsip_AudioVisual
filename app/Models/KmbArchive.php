<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KmbArchive extends Model
{
    public const MEDIA_TYPES = [
        'video' => 'Video KMB',
        'audio' => 'Audio KMB',
        'foto' => 'Foto Dokumentasi',
        'dokumen' => 'Dokumen Digital',
    ];

    public const SECTIONS = [
        'video' => 'Arsip Video KMB',
        'audio' => 'Arsip Audio',
        'foto' => 'Arsip Foto',
        'produksi' => 'Arsip Produksi KMB',
        'kegiatan' => 'Arsip Kegiatan',
        'live_production' => 'Arsip Live Production',
        'wawancara' => 'Arsip Wawancara',
        'dokumenter' => 'Arsip Dokumenter',
    ];

    public const STATUSES = [
        'tersedia' => 'Tersedia',
        'dipinjam' => 'Dipinjam',
        'arsip_final' => 'Arsip Final',
        'draft' => 'Draft Produksi',
    ];

    protected $fillable = [
        'archive_number',
        'title',
        'kmb_category_id',
        'kmb_folder_id',
        'media_type',
        'archive_section',
        'platform_target',
        'activity_date',
        'production_date',
        'publish_date',
        'producer_name',
        'production_team',
        'cameraman_name',
        'editor_name',
        'source_person',
        'location',
        'media_duration',
        'file_format',
        'file_size',
        'description',
        'keywords',
        'status',
        'thumbnail_url',
        'media_path',
        'external_media_url',
        'original_filename',
        'mime_type',
        'uploaded_by',
    ];

    protected function casts(): array
    {
        return [
            'activity_date' => 'date:Y-m-d',
            'production_date' => 'date:Y-m-d',
            'publish_date' => 'date:Y-m-d',
            'file_size' => 'integer',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(KmbCategory::class, 'kmb_category_id');
    }

    public function folder(): BelongsTo
    {
        return $this->belongsTo(KmbFolder::class, 'kmb_folder_id');
    }

    public function loans(): HasMany
    {
        return $this->hasMany(KmbLoan::class)->latest('id');
    }

    public function toFrontendArray(): array
    {
        $mediaUrl = $this->media_path
            ? route('api.kmb.media', ['kmbArchive' => $this->id])
            : $this->external_media_url;

        return [
            'id' => $this->id,
            'archive_number' => $this->archive_number,
            'title' => $this->title,
            'kmb_category_id' => $this->kmb_category_id,
            'category_name' => $this->category?->name ?? 'Umum KMB',
            'category_color' => $this->category?->color ?? '#0b1f3a',
            'kmb_folder_id' => $this->kmb_folder_id,
            'folder_name' => $this->folder?->name ?? 'Root KMB',
            'folder_path' => $this->folder?->path ?? '/',
            'media_type' => $this->media_type,
            'media_type_label' => self::MEDIA_TYPES[$this->media_type] ?? $this->media_type,
            'archive_section' => $this->archive_section,
            'section_label' => self::SECTIONS[$this->archive_section] ?? $this->archive_section,
            'platform_target' => $this->platform_target ?: 'Multi-Platform Digital',
            'activity_date' => $this->activity_date?->format('Y-m-d'),
            'production_date' => $this->production_date?->format('Y-m-d'),
            'publish_date' => $this->publish_date?->format('Y-m-d'),
            'producer_name' => $this->producer_name,
            'production_team' => $this->production_team ?: 'Tim Produksi KMB',
            'cameraman_name' => $this->cameraman_name,
            'editor_name' => $this->editor_name,
            'source_person' => $this->source_person,
            'location' => $this->location,
            'media_duration' => $this->media_duration,
            'file_format' => $this->file_format,
            'file_size' => $this->file_size,
            'description' => $this->description,
            'keywords' => $this->keywords,
            'status' => $this->status,
            'status_label' => self::STATUSES[$this->status] ?? $this->status,
            'thumbnail_url' => $this->thumbnail_url,
            'media_url' => $mediaUrl,
            'external_media_url' => $this->external_media_url,
            'is_private_file' => (bool) $this->media_path,
            'original_filename' => $this->original_filename,
            'mime_type' => $this->mime_type,
            'uploaded_by' => $this->uploaded_by,
            'created_at' => $this->created_at?->format('Y-m-d H:i'),
        ];
    }
}
