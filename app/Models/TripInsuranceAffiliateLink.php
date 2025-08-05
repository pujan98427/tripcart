<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TripInsuranceAffiliateLink extends Model
{
    use HasFactory;

    protected $table = 'trip_insurance_affiliate_links';

    protected $fillable = [
        'trip_id',
        'link_label',
        'link_url',
        'description',
    ];

    public function trip(): BelongsTo
    {
        return $this->belongsTo(Trip::class);
    }

    public function scopeForTrip($query, $tripId)
    {
        return $query->where('trip_id', $tripId);
    }
}
