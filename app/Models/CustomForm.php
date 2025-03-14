<?php

namespace App\Models;

use App\Traits\Cacheable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class CustomForm extends Model
{
    use HasFactory, Cacheable;

    protected $fillable = [
        'agency_id',
        'title',
        'slug',
        'button_label',
        'is_active',
    ];

    public function Fields(): HasMany
    {
        return $this->hasMany(CustomFormField::class);
    }
    public function inquiryForm(): HasOne
    {
        return $this->hasOne(TripInquiryForm::class);
    }

    public function formSettings(): HasOne
    {
        return $this->hasOne(CustomFormSetting::class);
    }
    public function Settings(): HasOne
    {
        return $this->hasOne(CustomFormSetting::class);
    }

    public function scopeFilterByUserAgency($query)
    {
        return $query->where('agency_id', userAgency('id'));
    }

    public function scopeFilterByAgency($query)
    {
        return $query->where('agency_id', agency('id'));
    }

    public function agency()
    {
        return $this->belongsTo(Agency::class);
    }

    public function soldOutForm(): HasOne
    {
        return $this->hasOne(TripSoldOutForm::class);
    }
}
