<?php

namespace App\Models;

use App\Enums\PaymentGatewayType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\HasOne;

class PaymentGateway extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'icon',
        'type',
        'description',
        'is_active',
        'sort_order'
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

    public function consent(): HasOne
    {
        return $this->hasOne(GatewayMethodConset::class,'default_payment_gateway_id','id')->where('agency_id',userAgency('id'));
    }
    public function label(): HasOne
    {
        $query = $this->hasOne(PaymentLabel::class, 'payment_gateway_id', 'id');
        if (app()->runningInConsole()) {
            return $query;
        }
        if(in_array(\Request::route()->getName(), ["checkout","payments.custom","trip.detail"])){
            return $query->where('agency_id',agency('id'));    
        }
        return $query->where('agency_id',userAgency('id'));
    }
}
