<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'title',
    'author',
    'isbn',
    'category',
    'published_year',
    'quantity',
    'available_copies',
    'description',
])]
class Book extends Model
{
    /** @use HasFactory<\Database\Factories\BookFactory> */
    use HasFactory;

    public function loans(): HasMany
    {
        return $this->hasMany(Loan::class);
    }

    public function activeLoans(): HasMany
    {
        return $this->loans()->whereNull('returned_at');
    }

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }

    public function activeReservations(): HasMany
    {
        return $this->reservations()
            ->where('status', 'pending')
            ->whereDate('expires_at', '>=', today());
    }

    protected function casts(): array
    {
        return [
            'published_year' => 'integer',
            'quantity' => 'integer',
            'available_copies' => 'integer',
        ];
    }
}
