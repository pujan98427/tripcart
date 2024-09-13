<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BlockDate extends Model
{
    protected $fillable = [
        'agency_id',
        'is_global',
        'trip_id',
        'start_date',
        'end_date',
        'repeat_every_year',
    ];

    public function agency()
    {
        return $this->belongsTo(Agency::class);
    }

    public function trip()
    {
        return $this->belongsTo(Trip::class);
    }
    
}
