<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TravelInsurancePlanTrip extends Model
{
    use HasFactory;

    protected $table = 'travel_insurance_plan_trip';

    protected $fillable = [
        'trip_id',
        'travel_insurance_plan_id',
        'title',
        'slug',
        'short_description',
        'pricing_type',
        'price',
        'coverage_details',
        'label',
        'is_default',
        'order',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_default' => 'boolean',
        'order' => 'integer',
    ];

    public function trip(): BelongsTo
    {
        return $this->belongsTo(Trip::class);
    }

    public function travelInsurancePlan(): BelongsTo
    {
        return $this->belongsTo(TravelInsurancePlan::class);
    }

    public function getPriceFormatted(): string
    {
        if ($this->pricing_type === 'percentage') {
            return $this->price . '%';
        }

        return number_format($this->price, 2);
    }

    public function scopeForTrip($query, $tripId)
    {
        return $query->where('trip_id', $tripId);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('order');
    }

    public function scopeDefault($query)
    {
        return $query->where('is_default', true);
    }
}
