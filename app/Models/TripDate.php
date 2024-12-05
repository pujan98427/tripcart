<?php

namespace App\Models;

use App\Services\Cache\TripCacheService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class TripDate extends Model
{
    use HasFactory;

    protected $table = 'trip_dates';

    protected $fillable = [
        'trip_id',
        'slug',
        'starting_at',
        'total_pax',
        'cutoff_time',
        'cutoff_type',
        'repeat_enabled',
        'repeats',
        'extras',
        'repeat_ends_at'
    ];

    protected $casts = [
        'starting_at' => 'datetime',
        'repeat_ends_at' => 'datetime'
    ];

    public function prices(): HasMany
    {
        return $this->hasMany(TripDatePrice::class);
    }
    public function timeSlot(): HasOne
    {
        return $this->hasOne(TripTimeSlot::class);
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
//        static::deleted(function ($model) {
//            TripCacheService::clearCacheByTrip($model->Trip);
//        });
    }
}
