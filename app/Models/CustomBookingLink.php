<?php

namespace App\Models;

use App\Traits\Cacheable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomBookingLink extends Model
{
    use HasFactory, Cacheable;
    protected $fillable = [
        'trip_id',
        'enabled',
        'type',
        'link',
        'open_in_new_tab',
        'html_code'
    ];
    protected $casts = [
        'enabled' => 'boolean',
        'open_in_new_tab' => 'boolean'
    ];
    /**
     * Get the trip that owns the custom booking link.
     */
    public function trip()
    {
        return $this->belongsTo(Trip::class);
    }
}
