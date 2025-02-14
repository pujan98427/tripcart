<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RatingReviewImage extends Model
{
    use HasFactory;

    protected $fillable = [
        'rating_review_id',
        'image_path',
    ];

    public function review(): BelongsTo
    {
        return $this->belongsTo(RatingReview::class);
    }
} 