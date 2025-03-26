<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class TripPriceCategory extends Model
{
    use HasFactory;

    protected $table = 'trip_price_categories';

    protected $fillable = [
        'user_id',
        'agency_id',
        'label',
        'localized',
        'slug',
        'age_group',
        'description',
        'is_default',
        'is_system_populated',
        'status'
    ];

    public function accountings(): MorphMany
    {
        return $this->morphMany(Bookkeeping::class, 'accountable');
    }

    public function tripPrice(): HasOne
    {
        return $this->hasOne(TripPrice::class);
    }
}
