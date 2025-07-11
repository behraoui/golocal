<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\App;

class Restaurant extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'name',
        'description',
        'address',
        'phone_number',
        'main_image_path',
        'is_open',
    ];

    protected function casts(): array
    {
        return [
            'name' => 'array',
            'description' => 'array',
            'is_open' => 'boolean',
        ];
    }

    // Relationship to the owner (a User)
    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // A restaurant has many menu items
    public function menuItems(): HasMany
    {
        return $this->hasMany(MenuItem::class);
    }

    // A restaurant can have many food orders
    public function foodOrders(): HasMany
    {
        return $this->hasMany(FoodOrder::class);
    }

    // Polymorphic relationship for reviews
    public function reviews(): MorphMany
    {
        return $this->morphMany(Review::class, 'reviewable');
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
