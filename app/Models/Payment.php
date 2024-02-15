<?php

namespace App\Models;

use App\Enums\PaymentStatusType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    protected $fillable = [
        'payment_gateway_id',
        'booking_id',
        'status',
        'token',
        'session_id'
    ];

    protected $casts = [
        'status' => PaymentStatusType::class,
    ];

    public function paymentGateway(): BelongsTo
    {
        return $this->belongsTo(PaymentGateway::class);
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }
}
