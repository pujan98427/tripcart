<?php

namespace App\Models\CustomPayment;

use App\Models\Trip;
use App\Models\PaymentGateway;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class CustomPayment extends Model
{
    use HasFactory;
    protected $fillable = ['payment_code', 'agency_id', 'payment_flag', 'trip_id', 'session_id', 'title', 'currency', 'amount', 'payment_gateway_id', 'token', 'status', 'is_payment_settled'];

    public function paymentGateway(): BelongsTo
    {
        return $this->belongsTo(PaymentGateway::class);
    }
    public function booking(): HasOne
    {
        return $this->hasOne(CustomBooking::class, 'payment_flag', 'payment_flag');
    }
    public function invoice(): HasOne
    {
        return $this->hasOne(CustomInvoice::class, 'payment_flag', 'payment_flag');
    }
    public function bookingTraveler(): HasOne
    {
        return $this->hasOne(CustomBookingTraveler::class, 'payment_code', 'payment_code');
    }

    public function invoiceTraveler(): HasOne
    {
        return $this->hasOne(CustomInvoiceTraveler::class, 'payment_code', 'payment_code');
    }
    public function scopeFilterByUserAgency($query)
    {
        return $query->where('agency_id', userAgency('id'));
    }
    public function trip(): BelongsTo
    {
        return $this->belongsTo(Trip::class);
    }
}
