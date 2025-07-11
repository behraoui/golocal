<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Review extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'reviewable_id',
        'reviewable_type',
        'rating',
        'comment',
    ];

    // Relationship to the user who wrote the review
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // The polymorphic relationship
    public function reviewable(): MorphTo
    {
        return $this->morphTo();
    }
}
