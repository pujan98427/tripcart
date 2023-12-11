<?php

namespace App\Models;

use App\Traits\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TripDestination extends Model
{
    use HasFactory, Sluggable;

    protected $guarded = ['id'];

    public function trips(): HasMany
    {
        return $this->hasMany(Trip::class);
    }
}
