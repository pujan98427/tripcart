<?php

namespace App\Models\CustomPayment;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomPayment extends Model
{
    use HasFactory;
    protected $fillable = ['payment_code', 'agency_id', 'payment_flag', 'trip_id', 'session_id', 'title', 'currency', 'amount', 'payment_gateway_id', 'token','status', 'is_payment_settled'];
}
