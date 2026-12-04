<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PromoLoan extends Model
{
    protected $fillable = [
        'loan_code',
        'promo_archive_id',
        'borrower_name',
        'borrower_unit',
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
        return $this->belongsTo(PromoArchive::class, 'promo_archive_id');
    }

    public function toFrontendArray(): array
    {
        return [
            'id' => $this->id,
            'loan_code' => $this->loan_code,
            'promo_archive_id' => $this->promo_archive_id,
            'archive_number' => $this->archive?->archive_number,
            'archive_title' => $this->archive?->title,
            'borrower_name' => $this->borrower_name,
            'borrower_unit' => $this->borrower_unit,
            'purpose' => $this->purpose,
            'borrowed_at' => $this->borrowed_at?->format('Y-m-d'),
            'due_date' => $this->due_date?->format('Y-m-d'),
            'returned_at' => $this->returned_at?->format('Y-m-d'),
            'status' => $this->status,
            'return_condition' => $this->return_condition,
            'return_notes' => $this->return_notes,
        ];
    }
}
