<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TravelInsurancePlan extends Model
{
    use HasFactory;

    protected $fillable = [
        'agency_id',
        'travel_insurance_id',
        'slug',
        'title',
        'short_description',
        'pricing_type',
        'fixed_price',
        'percentage',
        'coverage_details',
        'label',
        'is_active',
    ];

    protected $casts = [
        'fixed_price' => 'decimal:2',
        'percentage' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function agency(): BelongsTo
    {
        return $this->belongsTo(Agency::class);
    }

    public function travelInsurance(): BelongsTo
    {
        return $this->belongsTo(TravelInsurance::class);
    }

    public function getPriceAttribute(): float
    {
        return $this->pricing_type === 'fixed' ? $this->fixed_price : $this->percentage;
    }
}
