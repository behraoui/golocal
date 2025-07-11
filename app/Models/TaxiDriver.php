<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TaxiDriver extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'license_plate',
        'vehicle_model',
        'phone_number',
        'is_verified',
        'status',
        'current_latitude',
        'current_longitude',
    ];

    protected function casts(): array
    {
        return [
            'is_verified' => 'boolean',
            'current_latitude' => 'decimal:8',
            'current_longitude' => 'decimal:8',
        ];
    }

    // Relationship back to the User model
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
