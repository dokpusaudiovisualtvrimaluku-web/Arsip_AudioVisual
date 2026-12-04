<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BroadcastProgram extends Model
{
    public const STAGES = [
        'perencanaan' => 'Perencanaan',
        'pra_produksi' => 'Pra Produksi',
        'produksi' => 'Produksi',
        'pasca_produksi' => 'Pasca Produksi & QC',
        'siap_tayang' => 'Siap Tayang',
        'tayang' => 'Sudah Tayang',
    ];

    public const CATEGORIES = [
        'Talkshow',
        'Full Tayangan',
        'Budaya & Hiburan',
        'Dokumenter',
        'Olahraga',
        'Religi & Edukasi',
    ];

    public const FORMATS = ['Live', 'Tapping', 'Semi-Live'];
    public const PRIORITIES = ['tinggi', 'normal', 'rendah'];
    public const QC_STATUSES = ['menunggu', 'revisi', 'lulus'];

    protected $fillable = [
        'code',
        'title',
        'category',
        'format_type',
        'stage',
        'priority',
        'progress',
        'producer_name',
        'editor_name',
        'team_lead_name',
        'studio_location',
        'duration_minutes',
        'target_air_date',
        'production_date',
        'qc_status',
        'qc_notes',
        'concept_notes',
        'crew_notes',
        'budget_estimate',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'target_air_date' => 'date:Y-m-d',
            'production_date' => 'date:Y-m-d',
            'progress' => 'integer',
            'duration_minutes' => 'integer',
            'budget_estimate' => 'integer',
        ];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(ProgramSchedule::class)->orderBy('air_date')->orderBy('start_time');
    }

    public function evaluations(): HasMany
    {
        return $this->hasMany(ProgramEvaluation::class)->latest('evaluated_at');
    }

    public function documents(): HasMany
    {
        return $this->hasMany(ProgramDocument::class)->latest('id');
    }

    public function toFrontendArray(): array
    {
        return [
            'id' => $this->id,
            'code' => $this->code,
            'title' => $this->title,
            'category' => $this->category,
            'format_type' => $this->format_type,
            'stage' => $this->stage,
            'stage_label' => self::STAGES[$this->stage] ?? $this->stage,
            'priority' => $this->priority,
            'progress' => $this->progress,
            'producer_name' => $this->producer_name,
            'editor_name' => $this->editor_name,
            'team_lead_name' => $this->team_lead_name,
            'studio_location' => $this->studio_location,
            'duration_minutes' => $this->duration_minutes,
            'target_air_date' => $this->target_air_date?->format('Y-m-d'),
            'production_date' => $this->production_date?->format('Y-m-d'),
            'qc_status' => $this->qc_status,
            'qc_notes' => $this->qc_notes,
            'concept_notes' => $this->concept_notes,
            'crew_notes' => $this->crew_notes,
            'budget_estimate' => $this->budget_estimate,
            'schedules_count' => $this->schedules_count ?? $this->schedules()->count(),
            'documents_count' => $this->documents_count ?? $this->documents()->count(),
            'evaluations_count' => $this->evaluations_count ?? $this->evaluations()->count(),
            'updated_at' => $this->updated_at?->format('Y-m-d H:i'),
        ];
    }
}
