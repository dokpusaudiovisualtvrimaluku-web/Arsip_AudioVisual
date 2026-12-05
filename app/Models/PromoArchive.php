<?php

namespace App\Models;

use App\Support\ArchivalCompliance;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class PromoArchive extends Model
{
    public const MEDIA_TYPES = [
        'video' => 'Video Promo',
        'audio' => 'Audio Promo',
        'foto' => 'Foto Dokumentasi',
        'desain' => 'Desain Grafis / Poster',
        'dokumen' => 'Dokumen Produksi',
    ];

    public const SECTIONS = [
        'video' => 'Arsip Video Promo',
        'audio' => 'Arsip Audio Promo',
        'foto' => 'Arsip Foto Promo',
        'desain' => 'Arsip Desain Grafis',
        'produksi' => 'Arsip Produksi Promo',
        'ilm' => 'Arsip Iklan Layanan (ILM)',
        'kampanye' => 'Arsip Kampanye & Jadwal',
    ];

    public const CHANNELS = [
        'TVRI Maluku',
        'TV On-Air',
        'YouTube TVRI Maluku',
        'Instagram & TikTok',
        'Website TVRI Maluku',
        'Media Luar Ruang & Event',
    ];

    public const STATUSES = [
        'tayang_aktif' => 'Aktif',
        'tersedia' => 'Tersedia',
        'dipinjam' => 'Dipinjam',
        'arsip_final' => 'Arsip Final',
        'draft' => 'Draft Kreatif',
    ];

    protected $fillable = [
        'archive_number',
        'classification_code',
        'title',
        'promo_category_id',
        'promo_folder_id',
        'media_type',
        'archive_section',
        'campaign_name',
        'distribution_channel',
        'production_date',
        'broadcast_start_date',
        'broadcast_end_date',
        'creative_team',
        'producer_name',
        'cameraman_name',
        'editor_name',
        'designer_name',
        'production_location',
        'client_partner',
        'media_duration',
        'file_format',
        'file_size',
        'resolution',
        'copyright_license',
        'responsible_person',
        'description',
        'keywords',
        'status',
        'security_classification',
        'active_retention_years',
        'inactive_retention_years',
        'retention_until',
        'final_disposition',
        'notes',
        'thumbnail_url',
        'media_path',
        'external_media_url',
        'google_drive_url',
        'original_filename',
        'mime_type',
        'file_checksum',
        'checksum_verified_at',
        'uploaded_by',
    ];

    protected function casts(): array
    {
        return [
            'production_date' => 'date:Y-m-d',
            'broadcast_start_date' => 'date:Y-m-d',
            'broadcast_end_date' => 'date:Y-m-d',
            'retention_until' => 'date:Y-m-d',
            'file_size' => 'integer',
            'active_retention_years' => 'integer',
            'inactive_retention_years' => 'integer',
            'checksum_verified_at' => 'datetime',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(PromoCategory::class, 'promo_category_id');
    }

    public function folder(): BelongsTo
    {
        return $this->belongsTo(PromoFolder::class, 'promo_folder_id');
    }

    public function loans(): HasMany
    {
        return $this->hasMany(PromoLoan::class)->latest('id');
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
            ? $baseUrl . route('api.promo.media', ['promoArchive' => $this->id], false)
            : $this->external_media_url;
        $thumbnailUrl = $this->resolvedThumbnailUrl($mediaUrl);

        $compliance = ArchivalCompliance::metadataPayload(
            $this,
            $this->broadcast_start_date ?? $this->production_date ?? $this->created_at,
            'PM.01',
        );

        return array_merge([
            'id' => $this->id,
            'archive_number' => $this->archive_number,
            'title' => $this->title,
            'promo_category_id' => $this->promo_category_id,
            'category_name' => $this->category?->name ?? 'Umum Promo',
            'category_color' => $this->category?->color ?? '#0b1f3a',
            'promo_folder_id' => $this->promo_folder_id,
            'folder_name' => $this->folder?->name ?? 'Root Promo',
            'folder_path' => $this->folder?->path ?? '/',
            'media_type' => $this->media_type,
            'media_type_label' => self::MEDIA_TYPES[$this->media_type] ?? $this->media_type,
            'archive_section' => $this->archive_section,
            'section_label' => self::SECTIONS[$this->archive_section] ?? $this->archive_section,
            'campaign_name' => $this->campaign_name ?: 'Kampanye Reguler TVRI Maluku',
            'distribution_channel' => $this->distribution_channel ?: 'TV On-Air',
            'production_date' => $this->production_date?->format('Y-m-d'),
            'broadcast_start_date' => $this->broadcast_start_date?->format('Y-m-d'),
            'broadcast_end_date' => $this->broadcast_end_date?->format('Y-m-d'),
            'creative_team' => $this->creative_team ?: 'Tim Kreatif Promo',
            'producer_name' => $this->producer_name,
            'cameraman_name' => $this->cameraman_name,
            'editor_name' => $this->editor_name,
            'designer_name' => $this->designer_name,
            'production_location' => $this->production_location,
            'client_partner' => $this->client_partner,
            'media_duration' => $this->media_duration,
            'file_format' => $this->file_format,
            'file_size' => $this->file_size,
            'resolution' => $this->resolution ?: '1920 × 1080',
            'description' => $this->description,
            'keywords' => $this->keywords,
            'status' => $this->status,
            'status_label' => self::STATUSES[$this->status] ?? $this->status,
            'notes' => $this->notes,
            'thumbnail_url' => $thumbnailUrl,
            'media_url' => $mediaUrl,
            'external_media_url' => $this->external_media_url,
            'google_drive_url' => $this->google_drive_url,
            'is_private_file' => (bool) $this->media_path,
            'is_image_media' => $this->isImageMedia(),
            'original_filename' => $this->original_filename,
            'mime_type' => $this->mime_type,
            'uploaded_by' => $this->uploaded_by,
            'created_at' => $this->created_at?->format('Y-m-d H:i'),
        ], $compliance, [
            'responsible_person' => $this->responsible_person ?: $this->producer_name,
        ]);
    }
}
