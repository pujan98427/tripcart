<?php

namespace App\Models;

use App\Traits\Cacheable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class TripDate extends Model
{
    use HasFactory, Cacheable;

    protected $table = 'trip_dates';

    protected $fillable = [
        'trip_id',
        'slug',
        'starting_at',
        'total_pax',
        'cutoff_time',
        'cutoff_type',
        'repeat_enabled',
        'repeats',
        'extras',
        'repeat_ends_at'
    ];

    protected $casts = [
        'starting_at' => 'datetime',
        'repeat_ends_at' => 'datetime'
    ];

    public function prices(): HasMany
    {
        return $this->hasMany(TripDatePrice::class);
    }
    public function timeSlot(): HasOne
    {
        return $this->hasOne(TripTimeSlot::class);
    }
    public function Trip(): BelongsTo
    {
        return $this->belongsTo(Trip::class);
    }

    public function defaultCategoryPrice(): HasOne
    {
        return $this->hasOne(TripDatePrice::class)
           ->whereHas('priceCategory', function ($query) {
               $query->where('is_default', 1);
           })
            ->orWhereHas('priceCategory', function ($query) {
                $query->orderBy('id');
            });
    }
}
