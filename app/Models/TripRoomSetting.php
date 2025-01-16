<?php

namespace App\Models;

use App\Traits\Cacheable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TripRoomSetting extends Model
{
    use HasFactory, Cacheable;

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
    public function bookKeepings()
    {
        return $this->morphMany(BookKeeping::class, 'accountable_type', 'accountable_id');
    }
}
