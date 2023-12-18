<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TripPriceGroup extends Model
{
    use HasFactory;

    protected $table = 'trip_price_groups';

    protected $fillable = [
        'trip_price_id',
        'min_person',
        'max_person',
        'price'
    ];
}
