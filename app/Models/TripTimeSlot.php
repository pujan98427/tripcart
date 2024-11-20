<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TripTimeSlot extends Model
{
    use HasFactory;
    public $timestamps = false;

    protected $fillable = [
        'trip_id',
        'trip_date_id',
        'time_slots',
        'is_hours_enabled',
    ];

    protected $casts = [
        'time_slots' => 'array',
        'is_hours_enabled' => 'boolean',
    ];
}
