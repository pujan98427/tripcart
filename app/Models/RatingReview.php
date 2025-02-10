<?php

namespace App\Models;

use App\Enums\ReviewType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RatingReview extends Model
{
    use HasFactory;

    protected $fillable = [
        'type',
        'agency_id',
        'username',
        'rating',
        'title',
        'description',
        'user_avatar',
        'review_time',
    ];

    protected $casts = [
        'review_time' => 'datetime',
        'type' => ReviewType::class,
    ];

    public function images(): HasMany
    {
        return $this->hasMany(RatingReviewImage::class);
    }

    public function agency(): BelongsTo
    {
        return $this->belongsTo(Agency::class);
    }

    public function trips(): BelongsToMany
    {
        return $this->belongsToMany(Trip::class, 'rating_review_trips')
            ->withTimestamps();
    }
} 