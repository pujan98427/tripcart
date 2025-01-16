<?php

namespace App\Models;

use App\Traits\Cacheable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphOne;

class TripInfo extends Model
{
    use HasFactory, Cacheable;

    protected $fillable = [
        'name',
        'slug',
        'order'
    ];
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function tripinfo(): MorphOne
    {
        return $this->morphOne(UserTripInfo::class, 'infoable');
    }
}
