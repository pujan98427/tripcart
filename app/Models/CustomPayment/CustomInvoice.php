<?php

namespace App\Models\CustomPayment;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class CustomInvoice extends Model
{
    use HasFactory;
    protected $fillable = ['agency_id', 'invoice_code', 'title', 'description', 'price', 'payment_flag', 'payment_code', 'current_travelers', 'is_published'];
    protected $casts = [
        'description' => 'json',
    ];
    public function leadTraveler(): HasOne
    {
        return $this->hasOne(CustomInvoiceTraveler::class)->where('is_lead_traveler', true);
    }
    public function generalTravelers(): HasMany
    {
        return $this->hasMany(CustomInvoiceTraveler::class)->where('is_lead_traveler', false);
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
