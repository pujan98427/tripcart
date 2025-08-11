<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TravelInsurance extends Model
{
    use HasFactory;

    protected $fillable = [
        'agency_id',
        'slug',
        'section_title',
        'description',
        'question',
        'yes_label',
        'no_label',
        'insurance_plans_title',
        'view_details_button_label',
        'display_per_day_price_breakdown',
    ];

    protected $casts = [
        'display_per_day_price_breakdown' => 'boolean',
    ];

    public function agency(): BelongsTo
    {
        return $this->belongsTo(Agency::class);
    }

    public function plans(): HasMany
    {
        return $this->hasMany(TravelInsurancePlan::class);
    }
}
