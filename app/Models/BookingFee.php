<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BookingFee extends Model
{
    use HasFactory;

    protected $fillable=[
        'agency_id',
        'user_id',
        'booking_fee_label',
        'booking_fee_percentage',
        'show_booking_fee',
        'booking_fee_tooltip',
    ];

    public function agency()
    {
        return $this->belongsTo(Agency::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
