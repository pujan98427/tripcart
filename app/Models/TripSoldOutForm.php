<?php

namespace App\Models;

use App\Services\Cache\TripCacheService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TripSoldOutForm extends Model
{
    use HasFactory;

    protected $fillable = [
        'agency_id',
        'custom_form_id',
        'button_label',
    ];

    public function CustomForm()
    {
        return $this->belongsTo(CustomForm::class);
    }

    public function scopeFilterByAgency($query)
    {
        return $query->where('agency_id', agency('id'));     
    }

    protected static function booted()
    {
        static::saved(function ($model) {
            TripCacheService::clearCacheBySoldOutForm($model);
        });
        static::deleted(function ($model) {
            TripCacheService::clearCacheBySoldOutForm($model);
        });
    }
}
