<?php

namespace App\Models\Tour;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ItineraryInfo extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'slug',
        'icon',
        'placeholder',
        'status',
        'agency_id',
        'is_deletable'
    ];

    public function infoValues(): HasMany
    {
        return $this->hasMany(TripItineraryInfo::class);
    }
}
