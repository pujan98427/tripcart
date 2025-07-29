<?php

namespace App\Models;

use App\Enums\ReviewType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Pipeline\Pipeline;
use App\QueryFilters\SearchReview;
use App\QueryFilters\SearchType;
use App\QueryFilters\SearchRating;
use App\QueryFilters\ShowDisableReview;
use App\QueryFilters\SortBy;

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
        'disable_review',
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

    public static function filteredRatingReviewList()
    {
        $reviews = RatingReview::query()
            ->with(['images','trips'])
            ->where('agency_id', userAgency('id'));

        // Only apply default sorting if no sort_by parameter is provided
        if (!request()->has('sort_by')) {
            $reviews = $reviews->latest();
        }

        return app(Pipeline::class)
            ->send($reviews)
            ->through([
                SearchReview::class,
                SearchType::class,
                SearchRating::class,
                ShowDisableReview::class,
                SortBy::class,
            ])
            ->thenReturn()
            ->paginate(request()->input('perPage', 10));
    }
} 