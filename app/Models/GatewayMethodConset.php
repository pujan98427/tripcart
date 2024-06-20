<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class GatewayMethodConset extends Model
{
    use HasFactory;
    protected $fillable = ['default_payment_gateway_id', 'gateway_method_ids', 'privacy_consent', 'terms_condition_page_id', 'is_default'];
    protected $casts = [
        'gateway_method_ids' => 'array',
    ];
    public function termsConditionPage(): HasOne
    {
        return $this->hasOne(BlogPage::class, 'id', 'terms_condition_page_id')->where('agency_id', userAgency('id'));
    }
}
