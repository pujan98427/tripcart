<?php

namespace App\Models;

use App\Services\Cache\GatewayCacheService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class GatewayMethodConset extends Model
{
    use HasFactory;
    protected $fillable = ['agency_id','default_payment_gateway_id', 'gateway_methods', 'privacy_consent', 'terms_condition_page_id','privacy_policy_page_id', 'is_default'];
    protected $casts = [
        'gateway_methods' => 'array',
    ];
    public function termsConditionPage(): HasOne
    {
        return $this->hasOne(BlogPage::class, 'id', 'terms_condition_page_id');
    }
    public function privacyPolicyPage(): HasOne
    {
        return $this->hasOne(BlogPage::class, 'id', 'privacy_policy_page_id');
    }

    // Define the scope to handle both cases
    public function scopeFilterByAgency($query)
    {
        return $query->where('agency_id', agency('id'));
    }
    protected static function booted()
    {
        static::saved(function ($model) {
            GatewayCacheService::clearCacheByGatewayMethod($model);
        });
        static::deleted(function ($model) {
            GatewayCacheService::clearCacheByGatewayMethod($model);
        });
    }
}
