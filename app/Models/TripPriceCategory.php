<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TripPriceCategory extends Model
{
    use HasFactory;

    protected $table = 'trip_price_categories';

    protected $fillable = [
        'user_id',
        'label',
        'localized',
        'slug',
        'is_default',
        'is_system_populated',
        'status'
    ];
}
