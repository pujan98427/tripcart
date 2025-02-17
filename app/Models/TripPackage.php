<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TripPackage extends Model
{
    use HasFactory;


    protected $fillable = [
        'name',
        'trip_id',
        'label',
        'is_default',
        'highlights',
        'description'
    ];

    public function trip(): BelongsTo
    {
        return $this->belongsTo(Trip::class, 'trip_id');
    }

    public function tripPrices()
    {
        return $this->hasMany(TripPrice::class, 'trip_package_id');
    }

    public function galleries()
    {
        return $this->morphMany(Galleryable::class, 'galleryable');
    }
}
