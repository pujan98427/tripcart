<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

class TripPackage extends Model
{
    use HasFactory;


    protected $fillable = [
        'name',
        'slug',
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

//    public function galleries()
//    {
//        return $this->morphMany(Galleryable::class, 'galleryable');
//    }

    public function galleries(): MorphToMany
    {
        return $this->morphToMany(Gallery::class, 'galleryable')->withPivot('thumbnail_path')->withTimestamps();
    }
}
