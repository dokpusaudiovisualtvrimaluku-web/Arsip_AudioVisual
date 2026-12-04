<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProgramSchedule extends Model
{
    public const STATUSES = [
        'terjadwal' => 'Terjadwal',
        'on_air' => 'On Air / Live',
        'selesai' => 'Selesai Tayang',
        'ditunda' => 'Ditunda',
    ];

    public const SLOT_TYPES = ['Pagi', 'Siang', 'Sore', 'Prime Time', 'Malam'];

    protected $fillable = [
        'broadcast_program_id',
        'air_date',
        'start_time',
        'end_time',
        'channel',
        'slot_type',
        'operator_name',
        'status',
        'link',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'air_date' => 'date:Y-m-d',
        ];
    }

    public function program(): BelongsTo
    {
        return $this->belongsTo(BroadcastProgram::class, 'broadcast_program_id');
    }

    public function toFrontendArray(): array
    {
        return [
            'id' => $this->id,
            'broadcast_program_id' => $this->broadcast_program_id,
            'program_code' => $this->program?->code,
            'program_title' => $this->program?->title,
            'program_category' => $this->program?->category,
            'air_date' => $this->air_date?->format('Y-m-d'),
            'start_time' => $this->start_time,
            'end_time' => $this->end_time,
            'channel' => $this->channel,
            'slot_type' => $this->slot_type,
            'operator_name' => $this->operator_name,
            'status' => $this->status,
            'status_label' => self::STATUSES[$this->status] ?? $this->status,
            'link' => $this->link,
            'notes' => $this->notes,
        ];
    }
}
