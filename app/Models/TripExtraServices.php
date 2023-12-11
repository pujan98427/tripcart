<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TripExtraServices extends Model
{
    use HasFactory;

    protected $fillable = [
        'services',
        'trip_id'
    ];
}
