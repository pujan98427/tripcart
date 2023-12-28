<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TripExtraService extends Model
{
    use HasFactory;

    protected $fillable = [
        'services',
        'trip_id'
    ];

    protected $table = 'trip_extra_services';
}
