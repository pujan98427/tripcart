<?php

namespace App\Models;

use App\Enums\PaymentGatewayCredentialFieldKeyType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class PaymentGatewayCredentialField extends Model
{
    protected $casts = [
        'key_type' => PaymentGatewayCredentialFieldKeyType::class
    ];

    public function paymentGateway(): BelongsTo
    {
        return $this->belongsTo(PaymentGateway::class);
    }
    public function credentialFields(): HasMany
    {
        return $this->hasMany(PaymentGatewayCredentialField::class);
    }
    public function credential(): HasOne
    {
        return $this->hasOne(UserPaymentGatewayCredential::class)->where('agency_id', userAgency('id'));
    }
    public function agencyCredential(): HasOne
    {
        return $this->hasOne(UserPaymentGatewayCredential::class)->where('agency_id', agency('id'));
    }
}
