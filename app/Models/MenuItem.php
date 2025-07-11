<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\App;

class MenuItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'restaurant_id',
        'name',
        'description',
        'price',
        'image_path',
        'is_available',
    ];

    protected function casts(): array
    {
        return [
            'name' => 'array',
            'description' => 'array',
            'price' => 'decimal:2',
            'is_available' => 'boolean',
        ];
    }

    // Relationship to the restaurant
    public function restaurant(): BelongsTo
    {
        return $this->belongsTo(Restaurant::class);
    }

    // Accessor for name in current language
    protected function name(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => json_decode($value, true)[App::getLocale()] ?? json_decode($value, true)['en'],
        );
    }

    // Accessor for description in current language
    protected function description(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => json_decode($value, true)[App::getLocale()] ?? json_decode($value, true)['en'],
        );
    }
}
