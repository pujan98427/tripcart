<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TripMap extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'iframe',
        'trip_id'
    ];
}
