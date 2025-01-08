<?php

namespace App\Models\CustomPayment;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomBooking extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'description', 'trip_id', 'start_at', 'end_at', 'time', 'max_travelers', 'current_travelers', 'payment_type', 'price', 'payment_flag'];
}
