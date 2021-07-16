<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'book_id',
    'member_id',
    'reserved_at',
    'expires_at',
    'fulfilled_at',
    'cancelled_at',
    'status',
    'notes',
])]
class Reservation extends Model
{
    /** @use HasFactory<\Database\Factories\ReservationFactory> */
    use HasFactory;

    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    public function getDisplayStatusAttribute(): string
    {
        if ($this->status === 'pending' && $this->expires_at->isBefore(today())) {
            return 'expired';
        }

        return $this->status;
    }

    public function getIsActiveAttribute(): bool
    {
        return $this->display_status === 'pending';
    }

    protected function casts(): array
    {
        return [
            'reserved_at' => 'date',
            'expires_at' => 'date',
            'fulfilled_at' => 'date',
            'cancelled_at' => 'date',
        ];
    }
}
