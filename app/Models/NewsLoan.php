<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NewsLoan extends Model
{
    protected $fillable = [
        'loan_code',
        'news_archive_id',
        'borrower_name',
        'borrower_unit',
        'borrower_contact',
        'purpose',
        'borrowed_at',
        'due_date',
        'returned_at',
        'status',
        'return_condition',
        'return_notes',
        'handled_by',
    ];

    protected function casts(): array
    {
        return [
            'borrowed_at' => 'date:Y-m-d',
            'due_date' => 'date:Y-m-d',
            'returned_at' => 'date:Y-m-d',
        ];
    }

    public function archive(): BelongsTo
    {
        return $this->belongsTo(NewsArchive::class, 'news_archive_id');
    }

    public function handler(): BelongsTo
    {
        return $this->belongsTo(User::class, 'handled_by');
    }

    public function toFrontendArray(): array
    {
        return [
            'id' => $this->id,
            'loan_code' => $this->loan_code,
            'news_archive_id' => $this->news_archive_id,
            'archive_number' => $this->archive?->archive_number,
            'archive_title' => $this->archive?->title,
            'borrower_name' => $this->borrower_name,
            'borrower_unit' => $this->borrower_unit,
            'borrower_contact' => $this->borrower_contact,
            'purpose' => $this->purpose,
            'borrowed_at' => $this->borrowed_at?->format('Y-m-d'),
            'due_date' => $this->due_date?->format('Y-m-d'),
            'returned_at' => $this->returned_at?->format('Y-m-d'),
            'status' => $this->status,
            'return_condition' => $this->return_condition,
            'return_notes' => $this->return_notes,
            'handler_name' => $this->handler?->name ?? 'Admin Arsip',
        ];
    }
}
