<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserPaymentGatewayCredential extends Model
{
    protected $fillable = [
        'agency_id',
        'user_id',
        'payment_gateway_credential_field_id',
        'value',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function paymentGatewayCredentialField(): BelongsTo
    {
        return $this->belongsTo(PaymentGatewayCredentialField::class);
    }

    // Define the scope to handle both cases
    public function scopeFilterByUserAgency($query)
    {
        return $query->where('agency_id', userAgency('id'));
    }
}
