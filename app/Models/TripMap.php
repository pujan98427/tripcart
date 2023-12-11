<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TripMap extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $fillable = [
        'iframe',
        'trip_id'
    ];
}
