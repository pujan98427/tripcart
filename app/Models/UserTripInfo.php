<?php

namespace App\Models;

use App\Traits\Cacheable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserTripInfo extends Model
{
    use HasFactory, Cacheable;

    protected $fillable = [
        'trip_id',
        'infoable_id',
        'infoable_type',
        'order',
        'value',
    ];

    public function trip(): BelongsTo
    {
        return $this->belongsTo(Trip::class);
    }

    public function infoable(): BelongsTo
    {
        return $this->morphTo();
    }
}
