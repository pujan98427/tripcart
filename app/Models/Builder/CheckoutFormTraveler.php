<?php

namespace App\Models\Builder;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CheckoutFormTraveler extends Model
{
    use HasFactory;

    protected $fillable = [
        'agency_id',
        'type',
        'form_fields',
        'status',
    ];

    protected $casts = [
        'form_fields' => 'array',
    ];

    public function scopeUserAgency($query)
    {
        return $query->where('agency_id', userAgency('id'));
    }

    public function scopeAgency($query)
    {
        return $query->where('agency_id', agency('id'));
    }

    public function scopeLeadTraveller($query)
    {
        return $query->where('type', 'lead_traveller');
    }

    public function scopeAdditionalTraveller($query)
    {
        return $query->where('type', 'additional_traveller');
    }
}
