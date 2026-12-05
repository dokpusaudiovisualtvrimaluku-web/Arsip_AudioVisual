<?php

namespace App\Models;

use App\Support\ArchivalCompliance;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class NewsArchive extends Model
{
    public const MEDIA_TYPES = [
        'video' => 'Video Berita',
        'audio' => 'Audio Berita',
        'foto' => 'Foto Jurnalistik',
        'dokumen' => 'Dokumen Berita',
    ];

    public const SECTIONS = [
        'berita' => 'Arsip Berita',
        'video' => 'Arsip Video Berita',
        'audio' => 'Arsip Audio',
        'foto' => 'Arsip Foto Jurnalistik',
        'live_report' => 'Arsip Live Report',
        'konferensi_pers' => 'Arsip Kunjungan Kepala Negara dan Pejabat Negara',
        'wawancara' => 'Arsip Wawancara',
        'investigasi' => 'Arsip Investigasi (Terbatas)',
    ];

    public const STATUSES = [
        'tersedia' => 'Tersedia',
        'dipinjam' => 'Dipinjam',
        'terbatas' => 'Akses Terbatas',
        'arsip_final' => 'Arsip Final',
        'draft' => 'Draft Redaksi',
    ];

    protected $fillable = [
        'archive_number',
        'classification_code',
        'title',
        'news_category_id',
        'news_folder_id',
        'media_type',
        'archive_section',
        'coverage_date',
        'production_date',
        'broadcast_date',
        'reporter_name',
        'cameraman_name',
        'editor_name',
        'source_person',
        'location',
        'media_duration',
        'file_format',
        'file_size',
        'resolution',
        'copyright_license',
        'responsible_person',
        'description',
        'keywords',
        'status',
        'is_restricted',
        'security_classification',
        'active_retention_years',
        'inactive_retention_years',
        'retention_until',
        'final_disposition',
        'thumbnail_url',
        'media_path',
        'external_media_url',
        'original_filename',
        'mime_type',
        'file_checksum',
        'checksum_verified_at',
        'uploaded_by',
    ];

    protected function casts(): array
    {
        return [
            'coverage_date' => 'date:Y-m-d',
            'production_date' => 'date:Y-m-d',
            'broadcast_date' => 'date:Y-m-d',
            'retention_until' => 'date:Y-m-d',
            'file_size' => 'integer',
            'active_retention_years' => 'integer',
            'inactive_retention_years' => 'integer',
            'is_restricted' => 'boolean',
            'checksum_verified_at' => 'datetime',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(NewsCategory::class, 'news_category_id');
    }

    public function folder(): BelongsTo
    {
        return $this->belongsTo(NewsFolder::class, 'news_folder_id');
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function loans(): HasMany
    {
        return $this->hasMany(NewsLoan::class)->latest('id');
    }

    public function isImageMedia(): bool
    {
        if (str_starts_with(strtolower((string) $this->mime_type), 'image/')) {
            return true;
        }

        $candidate = (string) ($this->media_path ?: $this->original_filename ?: $this->file_format);

        return (bool) preg_match('/\.(jpe?g|png|gif|webp|bmp|svg)$/i', $candidate)
            || in_array(strtoupper((string) $this->file_format), ['JPG', 'JPEG', 'PNG', 'GIF', 'WEBP', 'BMP', 'SVG'], true);
    }

    public function resolvedThumbnailUrl(?string $mediaUrl = null): ?string
    {
        $baseUrl = rtrim((string) request()->getBaseUrl(), '/');
        $raw = trim((string) ($this->thumbnail_url ?? ''));

        if ($raw !== '') {
            if (preg_match('#^(https?:)?//#i', $raw) || str_starts_with($raw, 'data:')) {
                return $raw;
            }

            $cleanPath = '/' . ltrim(str_replace('\\', '/', $raw), '/');
            if (str_starts_with($cleanPath, '/storage/')) {
                $relative = ltrim(substr($cleanPath, strlen('/storage/')), '/');
                if (Storage::disk('public')->exists($relative)) {
                    return $baseUrl . $cleanPath;
                }
            } else {
                return $baseUrl . $cleanPath;
            }
        }

        if ($this->media_path && $this->isImageMedia() && $mediaUrl) {
            return $mediaUrl;
        }

        if ($raw !== '') {
            $cleanPath = '/' . ltrim(str_replace('\\', '/', $raw), '/');

            return $baseUrl . $cleanPath;
        }

        return null;
    }

    public function toFrontendArray(): array
    {
        $baseUrl = rtrim((string) request()->getBaseUrl(), '/');
        $mediaUrl = $this->media_path
            ? $baseUrl . route('api.berita.media', ['newsArchive' => $this->id], false)
            : $this->external_media_url;
        $thumbnailUrl = $this->resolvedThumbnailUrl($mediaUrl);

        $compliance = ArchivalCompliance::metadataPayload(
            $this,
            $this->broadcast_date ?? $this->coverage_date ?? $this->production_date ?? $this->created_at,
            'BR.01',
        );

        return array_merge([
            'id' => $this->id,
            'archive_number' => $this->archive_number,
            'title' => $this->title,
            'news_category_id' => $this->news_category_id,
            'category_name' => $this->category?->name ?? 'Umum',
            'category_color' => $this->category?->color ?? '#0b3b75',
            'news_folder_id' => $this->news_folder_id,
            'folder_name' => $this->folder?->name ?? 'Root Arsip',
            'folder_path' => $this->folder?->path ?? '/',
            'media_type' => $this->media_type,
            'media_type_label' => self::MEDIA_TYPES[$this->media_type] ?? $this->media_type,
            'archive_section' => $this->archive_section,
            'section_label' => self::SECTIONS[$this->archive_section] ?? $this->archive_section,
            'coverage_date' => $this->coverage_date?->format('Y-m-d'),
            'production_date' => $this->production_date?->format('Y-m-d'),
            'broadcast_date' => $this->broadcast_date?->format('Y-m-d'),
            'reporter_name' => $this->reporter_name,
            'cameraman_name' => $this->cameraman_name,
            'editor_name' => $this->editor_name,
            'source_person' => $this->source_person,
            'location' => $this->location,
            'media_duration' => $this->media_duration,
            'file_format' => $this->file_format,
            'file_size' => $this->file_size,
            'resolution' => $this->resolution ?: '1920 × 1080',
            'description' => $this->description,
            'keywords' => $this->keywords,
            'status' => $this->status,
            'status_label' => self::STATUSES[$this->status] ?? $this->status,
            'is_restricted' => $this->is_restricted,
            'thumbnail_url' => $thumbnailUrl,
            'media_url' => $mediaUrl,
            'external_media_url' => $this->external_media_url,
            'is_private_file' => (bool) $this->media_path,
            'is_image_media' => $this->isImageMedia(),
            'original_filename' => $this->original_filename,
            'mime_type' => $this->mime_type,
            'uploaded_by' => $this->uploaded_by,
            'created_at' => $this->created_at?->format('Y-m-d H:i'),
        ], $compliance, [
            'responsible_person' => $this->responsible_person ?: $this->reporter_name,
        ]);
    }
}
