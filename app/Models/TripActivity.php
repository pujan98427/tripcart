<?php

namespace App\Models;

use App\Traits\Sluggable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TripActivity extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'is_active',
        'user_id'
    ];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function trips(): HasMany
    {
        return $this->hasMany(Trip::class);
    }
}
