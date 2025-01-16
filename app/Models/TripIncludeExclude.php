<?php

namespace App\Models;

use App\Traits\Cacheable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TripIncludeExclude extends Model
{
    use HasFactory, Cacheable;

    protected $fillable = [
        'trip_id', 'includes_title', 'includes_list', 'excludes_title', 'excludes_list'
    ];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
    public function trip(): BelongsTo
    {
        return $this->belongsTo(Trip::class);
    }
}
