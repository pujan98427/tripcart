<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BookingDate extends Model
{
    use HasFactory;

    protected $fillable = ['booking_id','trip_date_id','date','time'];

    public $timestamps = false;

    public function trip_date()
    {
        return $this->belongsTo(TripDate::class);
    }
}
