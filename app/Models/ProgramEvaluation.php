<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProgramEvaluation extends Model
{
    public const STATUSES = ['selesai', 'perlu_tindak_lanjut'];

    protected $fillable = [
        'broadcast_program_id',
        'evaluated_at',
        'evaluator_name',
        'content_score',
        'technical_score',
        'audience_reach',
        'rating_share',
        'summary',
        'recommendation',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'evaluated_at' => 'date:Y-m-d',
            'content_score' => 'integer',
            'technical_score' => 'integer',
            'audience_reach' => 'integer',
            'rating_share' => 'float',
        ];
    }

    public function program(): BelongsTo
    {
        return $this->belongsTo(BroadcastProgram::class, 'broadcast_program_id');
    }

    public function toFrontendArray(): array
    {
        $avgScore = round(($this->content_score + $this->technical_score) / 2, 1);

        return [
            'id' => $this->id,
            'broadcast_program_id' => $this->broadcast_program_id,
            'program_code' => $this->program?->code,
            'program_title' => $this->program?->title,
            'program_category' => $this->program?->category,
            'evaluated_at' => $this->evaluated_at?->format('Y-m-d'),
            'evaluator_name' => $this->evaluator_name,
            'content_score' => $this->content_score,
            'technical_score' => $this->technical_score,
            'average_score' => $avgScore,
            'audience_reach' => $this->audience_reach,
            'rating_share' => $this->rating_share,
            'summary' => $this->summary,
            'recommendation' => $this->recommendation,
            'status' => $this->status,
        ];
    }
}
