<?php

namespace App\Models;

use App\Services\Cache\TripCacheService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;

class TripPrice extends Model
{
    use HasFactory;

    protected $table = 'trip_prices';

    protected $fillable = [
        'trip_id',
        'trip_price_category_id',
        'selling_price',
        'selling_type',
        'crossed_price',
        'is_default',
        'min_pax',
        'max_pax',
        'has_group_discount',
    ];

    public function groupDiscounts(): MorphMany
    {
        return $this->morphMany(TripGroupDiscount::class, 'discountable');
    }

    public function TripPriceCategory(): BelongsTo
    {
        return $this->belongsTo(TripPriceCategory::class);
    }

    public function Trip(): BelongsTo
    {
        return $this->belongsTo(Trip::class);
    }
    protected static function booted()
    {
        static::saved(function ($model) {
            TripCacheService::clearCacheByTrip($model->Trip);
        });
        static::deleted(function ($model) {
            TripCacheService::clearCacheByTrip($model->Trip);
        });
    }
}
