<?php

namespace App\Models;


class TripPackage extends Model
{
    use HasFactory, SoftDeletes, Cacheable;


    protected $fillable = [
        'name',
        'tour_id',
        'label',
        'is_default',
        'highlights',
        'description'
    ];

    public function tour(): BelongsTo
    {
        return $this->belongsTo(Tour::class);
    }
}
