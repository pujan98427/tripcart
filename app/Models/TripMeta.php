<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TripMeta extends Model
{
    protected $fillable = [
        'trip_id',
        'metaable_id',
        'metaable_type',
    ];

    public function trip(): BelongsTo
    {
        return $this->belongsTo(Trip::class);
    }

}
