<?php

namespace App\Models;

use App\Enums\PaymentGatewayCredentialFieldKeyType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PaymentGatewayCredentialField extends Model
{
    protected $casts = [
        'key_type' => PaymentGatewayCredentialFieldKeyType::class
    ];

    public function paymentGateway(): BelongsTo
    {
        return $this->belongsTo(PaymentGateway::class);
    }
}
