<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PromoFolder extends Model
{
    protected $fillable = ['name', 'path', 'parent_id', 'description', 'created_by'];

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function archives(): HasMany
    {
        return $this->hasMany(PromoArchive::class);
    }

    public function toFrontendArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'path' => $this->path,
            'parent_id' => $this->parent_id,
            'description' => $this->description,
            'archives_count' => $this->archives_count ?? $this->archives()->count(),
        ];
    }
}
