<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class NewsFolder extends Model
{
    protected $fillable = [
        'name',
        'path',
        'parent_id',
        'description',
        'is_restricted',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'is_restricted' => 'boolean',
        ];
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id');
    }

    public function archives(): HasMany
    {
        return $this->hasMany(NewsArchive::class);
    }

    public function toFrontendArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'path' => $this->path,
            'parent_id' => $this->parent_id,
            'description' => $this->description,
            'is_restricted' => $this->is_restricted,
            'archives_count' => $this->archives_count ?? $this->archives()->count(),
        ];
    }
}
