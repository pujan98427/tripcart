<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class ManualBookkeeping extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_id',
        'accountable_type',
        'accountable_name',
        'quantity',
        'base_price',
    ];

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }
}
