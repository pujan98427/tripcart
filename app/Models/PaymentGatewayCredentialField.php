<?php

namespace App\Models;

use App\Enums\PaymentGatewayCredentialFieldKeyType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PaymentGatewayCredentialField extends Model
{
    protected $casts = [
        'key_type' => PaymentGatewayCredentialFieldKeyType::class
    ];

    public function paymentGateway(): BelongsTo
    {
        return $this->belongsTo(PaymentGateway::class);
    }

    public function userPaymentGatewayCredentials(): HasMany
    {
        return $this->hasMany(UserPaymentGatewayCredential::class);
    }
}
