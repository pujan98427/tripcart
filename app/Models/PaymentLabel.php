<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentLabel extends Model
{
    use HasFactory;
    public $timestamps = false;

    protected $fillable = ['payment_gateway_id', 'agency_id', 'payment_label', 'is_active'];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
    public function paymentGateway()
    {
        return $this->belongsTo(PaymentGateway::class);
    }
}
