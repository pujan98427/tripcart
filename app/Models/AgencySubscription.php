<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AgencySubscription extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['user_id', 'agency_id', 'plan_id', 'stripe_string', 'subscription_id', 'mode', 'invoice', 'amount', 'email', 'name', 'phone', 'customer', 'currency', 'payment_status', 'status', 'expires_at', 'created_at', 'updated_at'];

    public function plan()
    {
        return $this->belongsTo(PaymentPlan::class, 'plan_id', 'id');
    }
}
