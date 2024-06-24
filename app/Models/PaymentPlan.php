<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentPlan extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'currency',
        'monthly_stripe_string',
        'monthly_charge',
        'monthly_price_key',
        'annual_stripe_string',
        'annual_charge',
        'annual_price_key',
        'features',
        'storage_space',
        'email_size',
        'plan_order'
    ];

    protected $casts = [
        'features' => 'array',
    ];
}
