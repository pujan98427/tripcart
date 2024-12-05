<?php

namespace App\Models;

use App\Services\Cache\TripCacheService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TripRoomSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'trip_id',
        'global_room_setting_id',
        'price',
        'no_of_guests',
        'status',
    ];

    public function trip()
    {
        return $this->belongsTo(Trip::class);
    }

    public function globalRoomSetting()
    {
        return $this->belongsTo(GlobalRoomSetting::class);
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

    public function bookKeepings()
    {
        return $this->morphMany(BookKeeping::class, 'accountable_type', 'accountable_id');
    }
}
