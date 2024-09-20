<?php

namespace App\Models;

use App\Services\Cache\TripCacheService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TripFaq extends Model
{
    use HasFactory;

    protected $fillable = [
        'trip_id',
        'faqable_id',
        'faqable_type',
        'order'
    ];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function faq()
    {
        return $this->belongsTo(Faq::class, 'faqable_id');
    }

    public function faqable()
    {
        return $this->morphTo();
    }
    public function trip(): BelongsTo
    {
        return $this->belongsTo(Trip::class);
    }
    protected static function booted()
    {
        static::saved(function ($model) {
            TripCacheService::clearCacheByTrip($model->trip);
        });
        static::deleted(function ($model) {
            TripCacheService::clearCacheByTrip($model->trip);
        });
    }
}
