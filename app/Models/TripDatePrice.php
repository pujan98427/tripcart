<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TripDatePrice extends Model
{
    use HasFactory;

    protected $table = 'trip_date_prices';

    protected $fillable = [
        'trip_date_id',
        'trip_price_category_id',
        'selling_price',
        'selling_type',
        'crossed_price',
        'has_group_discount'
    ];
}
