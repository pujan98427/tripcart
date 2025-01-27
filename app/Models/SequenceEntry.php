<?php

namespace App\Models;

use App\Models\CustomPayment\CustomPayment;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SequenceEntry extends Model
{
    use HasFactory;

    protected $table = 'sequence_entries';

    protected $fillable = [
        'agency_id',
        'user_id',
        'resourceable_type',
        'resourceable_id',
        'customer_details',
        'booking_info',
        'sequence_email_id',
        'is_pending',
        'is_executed',
        'execute_at',
        'executed_at'
    ];

    protected $casts = [
        'execute_at' => 'datetime',
        'executed_at' => 'datetime',
        'created_at' => 'datetime',
        'customer_details' => 'json',
        'booking_info' => 'json'
    ];

    public function coach()
    {
        return $this->belongsTo(User::class,'user_id');
    }

    public function sequenceEmail()
    {
        return $this->belongsTo(EmailSequenceEmail::class, 'sequence_email_id');
    }

    public function scopeFilterByAgency($query)
    {
        return $query->where('agency_id', userAgency('id'));
    }

    public function emailLog()
    {
        return $this->hasOne(EmailLog::class);
    }

    public function scopeFilterByBooking($query)
    {
        return $query->where('resourceable_type', Booking::class);
    }
    
    public function scopeFilterByCustomBooking($query)
    {
        return $query->where('resourceable_type', CustomPayment::class);
    }
}
