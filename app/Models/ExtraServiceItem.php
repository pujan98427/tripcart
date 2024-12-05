<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphOne;

class ExtraServiceItem extends Model
{
    protected $fillable = [
        'user_id',
        'agency_id',
        'extra_service_id',
        'title',
        'slug',
        'description',
        'price',
        'order',
    ];

    public function user() : BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function extra_service() : BelongsTo
    {
        return $this->belongsTo(ExtraService::class, 'trip_extra_services', 'trip_id', 'extra_service_id')->withTimestamps();
    }

    public function defaultImage(): MorphOne
    {
        return $this->morphOne(Galleryable::class, 'galleryable')->oldest();
    }
}
