<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BookingInsurance extends Model
{
    protected $fillable = [
        'booking_id',
        'traveler_count',
        'insurance_type',
        'travel_insurance_plan_id',
        'insurance_plan_name',
        'insurance_price',
        'pricing_type',
        'insurance_link',
        'insurance_price_per_traveler',
        'insurance_total'
    ];


    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function travelInsurancePlan(): BelongsTo
    {
        return $this->belongsTo(TravelInsurancePlan::class);
    }
}
