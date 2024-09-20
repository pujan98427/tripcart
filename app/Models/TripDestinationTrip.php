<?php

namespace App\Models;

use App\Services\Cache\AgencyCacheService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class TripDestinationTrip extends Model
{
// TODO: link the factory with this model
        protected $fillable = [
          'trip_destination_id',
          'trip_id',
        ];

        protected $table = 'trip_destination_trip';

        public function trips(): BelongsToMany
        {
            return $this->belongsToMany(Trip::class);
        }

        public function trip_destinations(): BelongsToMany
        {
            return $this->belongsToMany(TripDestination::class);
        }
      protected static function booted()
    {
        static::saved(function ($model) {
            AgencyCacheService::clearCacheByCommonFeature($model);
        });
        static::deleted(function ($model) {
            AgencyCacheService::clearCacheByCommonFeature($model);
        });
    }
}
