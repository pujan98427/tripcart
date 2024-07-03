<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CustomTripMeta extends Model
{
    protected $fillable =[
        'user_id',
        'agency_id',
        'name',
        'slug',
        'icon'
    ];

    public function user() : BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
