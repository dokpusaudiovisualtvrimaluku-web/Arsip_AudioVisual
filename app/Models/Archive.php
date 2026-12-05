<?php

namespace App\Models;

use App\Support\ArchivalCompliance;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Archive extends Model
{
    public const CATEGORIES = ['Program', 'Berita', 'KMB', 'Promo'];

    public const BADGE_COLORS = [
        'bg-tvri-red',
        'bg-tvri-blue',
        'bg-emerald-600',
        'bg-purple-600',
        'bg-amber-500',
    ];

    /**
     * @var list<string>
     */
    protected $fillable = [
        'code',
        'classification_code',
        'title',
        'desc',
        'img',
        'duration',
        'broadcast_date',
        'file_format',
        'resolution',
        'copyright_license',
        'responsible_person',
        'security_classification',
        'active_retention_years',
        'inactive_retention_years',
        'retention_until',
        'final_disposition',
        'file_checksum',
        'checksum_verified_at',
        'category',
        'badge',
        'badge_color',
        'link',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'broadcast_date' => 'date:Y-m-d',
            'retention_until' => 'date:Y-m-d',
            'active_retention_years' => 'integer',
            'inactive_retention_years' => 'integer',
            'checksum_verified_at' => 'datetime',
        ];
    }

    public function bookmarkedByUsers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'bookmarks')->withTimestamps();
    }

    /**
     * Format record for the frontend SPA payload.
     *
     * @return array<string, mixed>
     */
    public function toFrontendArray(): array
    {
        $img = (string) ($this->img ?? '');
        if ($img !== '' && str_starts_with($img, '/storage/')) {
            $img = rtrim((string) request()->getBaseUrl(), '/') . $img;
        }

        $compliance = ArchivalCompliance::metadataPayload($this, $this->broadcast_date ?? $this->created_at, 'AV.01');

        return array_merge([
            'id' => $this->code,
            'dbId' => $this->id,
            'title' => $this->title,
            'desc' => $this->desc,
            'img' => $img,
            'duration' => $this->duration,
            'broadcast_date' => $this->broadcast_date?->format('Y-m-d'),
            'file_format' => $this->file_format ?: 'MP4',
            'resolution' => $this->resolution ?: '1920 × 1080',
            'category' => $this->category,
            'badge' => $this->badge,
            'badgeColor' => $this->badge_color,
            'link' => $this->link,
        ], $compliance);
    }
}
