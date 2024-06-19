<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GatewayMethodConset extends Model
{
    use HasFactory;
    protected $fillable = ['gateway_method_ids', 'privacy_consent', 'payment_gateway_id'];
    protected $casts = [
        'gateway_method_ids' => 'array',
    ];}
