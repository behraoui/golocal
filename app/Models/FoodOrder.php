<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FoodOrder extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'restaurant_id',
        'order_details',
        'total_price',
        'delivery_address',
        'status',
        'stripe_payment_id',
    ];

    protected function casts(): array
    {
        return [
            'order_details' => 'array',
            'total_price' => 'decimal:2',
        ];
    }

    // Relationship to the user who placed the order
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Relationship to the restaurant
    public function restaurant(): BelongsTo
    {
        return $this->belongsTo(Restaurant::class);
    }
}
