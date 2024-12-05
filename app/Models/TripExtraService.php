<?php

namespace App\Models;

use App\Services\Cache\TripCacheService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class TripExtraService extends Model
{
    use HasFactory;

    protected $fillable = [
        'extra_service_id',
        'trip_id',
        'order'
    ];

    protected $table = 'trip_extra_services';

    public function accountable(): MorphMany
    {
        return $this->morphMany(Bookkeeping::class, 'accountable');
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
