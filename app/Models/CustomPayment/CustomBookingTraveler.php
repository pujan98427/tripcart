<?php

namespace App\Models\CustomPayment;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomBookingTraveler extends Model
{
    use HasFactory;

    protected $fillable = ['custom_booking_id', 'first_name', 'last_name', 'email', 'notes', 'is_lead_traveler', 'dob', 'payment_code'];

    protected $casts = [
        'dob' => 'datetime'
    ];
}
