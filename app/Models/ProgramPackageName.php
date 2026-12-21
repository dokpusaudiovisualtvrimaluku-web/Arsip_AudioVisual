<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProgramPackageName extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'color',
        'description',
        'created_by',
    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function packages(): HasMany
    {
        return $this->hasMany(ProgramPackage::class, 'program_package_name_id')->latest('id');
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(ProgramSchedule::class, 'program_package_name_id')->latest('id');
    }

    /**
     * @return array<string, mixed>
     */
    public function toFrontendArray(): array
    {
        $packagesCount = $this->packages_count ?? $this->packages()->count();
        $unlinkedSchedulesCount = $this->unlinked_schedules_count
            ?? $this->schedules()->whereNull('program_package_id')->count();

        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'folder_path' => '/Arsip Program/'.$this->name,
            'storage_dir' => 'program-packages/'.$this->slug,
            'color' => $this->color ?: '#0b3b75',
            'description' => $this->description,
            'packages_count' => $packagesCount,
            'schedules_count' => $this->schedules_count ?? $this->schedules()->count(),
            'archives_count' => $packagesCount + $unlinkedSchedulesCount,
            'created_at' => $this->created_at?->format('Y-m-d H:i'),
        ];
    }
}
