<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TourBooking extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'tour_id',
        'booking_date',
        'number_of_participants',
        'total_price',
        'status',
        'stripe_payment_id',
    ];

    protected function casts(): array
    {
        return [
            'booking_date' => 'date',
            'total_price' => 'decimal:2',
        ];
    }

    // Relationship to the user who made the booking
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Relationship to the booked tour
    public function tour(): BelongsTo
    {
        return $this->belongsTo(Tour::class);
    }
}
