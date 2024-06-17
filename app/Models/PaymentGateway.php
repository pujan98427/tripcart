<?php

namespace App\Models;

use App\Enums\PaymentGatewayType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class PaymentGateway extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'type',
        'is_active'
    ];

    protected $casts = [
        'type' => PaymentGatewayType::class
    ];

    public function credentialFields(): HasMany
    {
        return $this->hasMany(PaymentGatewayCredentialField::class);
    }

    public function userCredentials(): HasManyThrough
    {
        return $this->hasManyThrough(UserPaymentGatewayCredential::class, PaymentGatewayCredentialField::class);
    }
}
