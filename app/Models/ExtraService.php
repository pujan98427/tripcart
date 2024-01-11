<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ExtraService extends Model
{
    protected $fillable = [
      'user_id',
      'title',
      'slug',
      'status',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function extra_service_items() : HasMany
    {
        return $this->hasMany(ExtraServiceItem::class, 'trip_extra_services', 'trip_id', 'extra_service_id');
    }

}
