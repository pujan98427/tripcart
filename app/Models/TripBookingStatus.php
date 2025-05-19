<?php

namespace App\Models;

use App\Traits\Cacheable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TripBookingStatus extends Model
{
    use HasFactory, Cacheable;
    protected $table = 'trip_booking_status';

    public $timestamps = false;

    protected $fillable = ['trip_id', 'trip_date_id', 'booking_count', 'starts_at', 'last_transaction'];

    public function trip(): BelongsTo
    {
        return $this->belongsTo(Trip::class);
    }
}
