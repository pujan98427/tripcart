<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class GatewayMethodConset extends Model
{
    use HasFactory;
    protected $fillable = ['default_payment_gateway_id', 'gateway_method_ids', 'privacy_consent', 'payment_gateway_id', 'is_default'];
    protected $casts = [
        'gateway_method_ids' => 'array',
    ];
    public function paymentGateway(): HasOne
    {
        return $this->hasOne(PaymentGateway::class, 'id', 'payment_gateway_id');
    }
}
