<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CouponUseLog extends Model
{
    use HasFactory;
    protected $fillable = [
        'coupon_id',
        'booking_id',
        'traveller_email',
        'is_used'
    ];
}
