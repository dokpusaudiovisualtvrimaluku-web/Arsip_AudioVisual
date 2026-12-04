<?php

namespace App\Models;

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
        'title',
        'desc',
        'img',
        'duration',
        'category',
        'badge',
        'badge_color',
        'link',
    ];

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
        return [
            'id' => $this->code,
            'dbId' => $this->id,
            'title' => $this->title,
            'desc' => $this->desc,
            'img' => $this->img,
            'duration' => $this->duration,
            'category' => $this->category,
            'badge' => $this->badge,
            'badgeColor' => $this->badge_color,
            'link' => $this->link,
        ];
    }
}
