<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PromoCategory extends Model
{
    protected $fillable = ['name', 'slug', 'color', 'description'];

    public function archives(): HasMany
    {
        return $this->hasMany(PromoArchive::class);
    }

    public function toFrontendArray(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'folder_path' => '/Arsip Promo/'.$this->name,
            'storage_dir' => 'promo-archives/'.$this->slug,
            'color' => $this->color,
            'description' => $this->description,
            'archives_count' => $this->archives_count ?? $this->archives()->count(),
        ];
    }
}
