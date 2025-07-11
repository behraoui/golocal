<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\App;

class Guide extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'bio',
        'phone_number',
        'languages_spoken',
        'is_verified',
    ];

    protected function casts(): array
    {
        return [
            'bio' => 'array',
            'languages_spoken' => 'array',
            'is_verified' => 'boolean',
        ];
    }

    // Relationship back to the User model
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Accessor for bio in current language
    protected function bio(): Attribute
    {
        return Attribute::make(
            get: fn ($value) => json_decode($value, true)[App::getLocale()] ?? json_decode($value, true)['en'],
        );
    }
}