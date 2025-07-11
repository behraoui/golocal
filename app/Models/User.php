<?php

namespace App\Models;

// ... (use statements)

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'is_guide', // Add is_guide to fillable
    ];

    // ... (hidden attributes and casts)

    // A user (as a guide) can create many tours
    public function toursAsGuide(): HasMany
    {
        return $this->hasMany(Tour::class, 'guide_id');
    }

    // A user can have one guide profile
    public function guideProfile(): HasOne
    {
        return $this->hasOne(Guide::class);
    }

    // ... (all other relationships from Phase 1)
}
