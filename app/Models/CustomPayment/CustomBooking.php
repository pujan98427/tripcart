<?php

namespace App\Models\CustomPayment;

use App\Models\Trip;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class CustomBooking extends Model
{
    use HasFactory;

    protected $fillable = ['admin_notes', 'agency_id', 'booking_code','booking_id', 'title', 'description', 'trip_id', 'start_at', 'end_at', 'time', 'max_travelers', 'current_travelers', 'payment_type', 'price', 'payment_flag', 'payment_code', 'is_published'];
    protected $casts = [
        'description' => 'json',
        'dob' => 'datetime',
    ];
    public function trip(): BelongsTo
    {
        return $this->belongsTo(Trip::class);
    }
    public function leadTraveler(): HasOne
    {
        return $this->hasOne(CustomBookingTraveler::class)->where('is_lead_traveler', true);
    }
    public function generalTravelers(): HasMany
    {
        return $this->hasMany(CustomBookingTraveler::class)->where('is_lead_traveler', false);
    }
    public function payments(): HasMany
    {
        return $this->hasMany(CustomPayment::class, 'payment_flag', 'payment_flag');
    }
    public function scopeFilterByUserAgency($query)
    {
        return $query->where('agency_id', userAgency('id'));
    }
}
