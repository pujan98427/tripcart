<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class CustomTourTab extends Model
{
    use HasFactory;

    protected $fillable = [
        'trip_id',
        'tour_tab_id',
        'description',
    ];

    public function trip() : BelongsTo
    {
        return $this->belongsTo(Trip::class);
    }

    public function tourTab() : BelongsTo
    {
        return $this->belongsTo(TourTabs::class);
    }
}
