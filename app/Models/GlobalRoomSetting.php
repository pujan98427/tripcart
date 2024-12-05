<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GlobalRoomSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'agency_id', 'room_type', 'slug', 'no_of_guests', 'description', 'long_description', 'status'
    ];

    public function tripRoomSettings()
    {
        return $this->hasMany(TripRoomSetting::class);
    }
}
