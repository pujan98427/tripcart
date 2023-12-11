<?php

namespace App\Models;

use App\Traits\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Trip extends Model
{
    use HasFactory, SoftDeletes, Sluggable;

    protected $guarded = ['id'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function itineraries(): HasMany
    {
        return $this->hasMany(TripItinerary::class);
    }

    public function include_excludes(): HasOne
    {
        return $this->hasOne(TripIncludeExclude::class);
    }

    public function map(): HasOne
    {
        return $this->hasOne(TripMap::class);
    }

    public function faqs(): HasMany
    {
        return $this->hasMany(TripFaq::class);
    }

    public function extra_service(): HasOne
    {
        return $this->hasOne(TripExtraServices::class);
    }
}
