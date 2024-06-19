<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GatewayMethodConset extends Model
{
    use HasFactory;
    protected $fillable = ['gateway_method_id', 'privacy_consent', 'payment_gateway_id'];
}
