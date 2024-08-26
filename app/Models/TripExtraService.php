<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class TripExtraService extends Model
{
    use HasFactory;

    protected $fillable = [
        'services',
        'trip_id'
    ];

    protected $table = 'trip_extra_services';

    public function accountable(): MorphMany
    {
        return $this->morphMany(Bookkeeping::class, 'accountable');
    }
}
