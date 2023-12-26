<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Permalink extends Model
{
    protected $fillable =[
      'user_id',
      'trip',
      'activity',
      'destination',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

}
