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

class Tour extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'description',
        'location',
        'price',
        'duration_hours',
        'max_participants',
        'main_image_path',
        'gallery_image_paths',
        'status',
        'guide_id',
    ];

    protected function casts(): array
    {
        return [
            'title' => 'array',
            'description' => 'array',
            'gallery_image_paths' => 'array',
            'price' => 'decimal:2',
        ];
    }

    // Relationship to the guide (a User)
    public function guide(): BelongsTo
    {
        return $this->belongsTo(User::class, 'guide_id');
    }

    // Relationship to tour bookings
    public function bookings(): HasMany
    {
        return $this->hasMany(TourBooking::class);
    }

    // Polymorphic relationship to reviews
    public function reviews(): MorphMany
    {
        return $this->morphMany(Review::class, 'reviewable');
    }

    // Accessor to get the title in the current locale
    protected function title(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => json_decode($value, true)[App::getLocale()] ?? json_decode($value, true)['en'],
        );
    }

    // Accessor to get the description in the current locale
    protected function description(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => json_decode($value, true)[App::getLocale()] ?? json_decode($value, true)['en'],
        );
    }
}
