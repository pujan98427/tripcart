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
        'nationality',
        'is_dynamic_traveller',
        'other_info',
        'form_info'
    ];

    protected $casts = [
        'dob' => 'datetime',
        'other_info' => 'array',
        'form_info' => 'array'
    ];

    public function bookings()
    {
        return $this->hasMany(Booking::class, 'id', 'booking_id');
    }

    public function category(): HasOne
    {
        return $this->hasOne(TripPriceCategory::class, 'id', 'trip_price_category_id');
    }
}
