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
        'program_package_name_id',
        'program_package_id',
        'package_name',
        'air_date',
        'start_time',
        'end_time',
        'channel',
        'slot_type',
        'operator_name',
        'status',
        'link',
        'file_path',
        'file_name',
        'file_size',
        'mime_type',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'air_date' => 'date:Y-m-d',
            'file_size' => 'integer',
        ];
    }

    public function program(): BelongsTo
    {
        return $this->belongsTo(BroadcastProgram::class, 'broadcast_program_id');
    }

    public function packageName(): BelongsTo
    {
        return $this->belongsTo(ProgramPackageName::class, 'program_package_name_id');
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(ProgramPackage::class, 'program_package_id');
    }

    public function toFrontendArray(): array
    {
        return [
            'id' => $this->id,
            'broadcast_program_id' => $this->broadcast_program_id,
            'program_package_name_id' => $this->program_package_name_id,
            'program_package_id' => $this->program_package_id,
            'package_name' => $this->packageName?->name ?? $this->package_name,
            'package_color' => $this->packageName?->color ?? '#0b3b75',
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
            'file_path' => $this->file_path,
            'file_name' => $this->file_name,
            'file_size' => $this->file_size,
            'mime_type' => $this->mime_type,
            'notes' => $this->notes,
        ];
    }
}
