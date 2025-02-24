<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Notifications\Notifiable;

class BookingTraveller extends Model
{
    use HasFactory, Notifiable;

    protected $table = 'booking_travellers';

    protected $fillable = [
        'trip_price_category_id',
        'booking_id',
        'honorific',
        'full_name',
        'email',
        'phone',
        'dob',
        'nationality'
    ];

    protected $casts = [
        'dob' => 'datetime'
    ];

    public function category(): HasOne
    {
        return $this->hasOne(TripPriceCategory::class, 'id', 'trip_price_category_id');
    }
}
