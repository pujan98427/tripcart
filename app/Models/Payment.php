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
        'session_id',
        'is_abandon_cart_email_sent',
        'abandon_cart_email_sent_at',
        'is_due_payment',
        'amount',
        'is_status_updated',
        'status_updated_at',
        'payment_method',
        'payment_intent',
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
