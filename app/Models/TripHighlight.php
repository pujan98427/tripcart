<?php

namespace App\Models;

use App\Traits\Cacheable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TripHighlight extends Model
{
    use HasFactory, Cacheable;

    protected $fillable = ['agency_id', 'description'];
    protected $casts = [
        'agency_id' => 'integer',
        'description' => 'json'
    ];
    public function agency(): BelongsTo
    {
        return $this->belongsTo(Agency::class);
    }
}
