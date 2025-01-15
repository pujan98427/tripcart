<?php

namespace App\Models\CustomPayment;

use App\Models\PaymentGateway;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CustomPayment extends Model
{
    use HasFactory;
    protected $fillable = ['payment_code', 'agency_id', 'payment_flag', 'trip_id', 'session_id', 'title', 'currency', 'amount', 'payment_gateway_id', 'token','status', 'is_payment_settled'];
    
    public function paymentGateway(): BelongsTo
    {
        return $this->belongsTo(PaymentGateway::class);
    }
}
