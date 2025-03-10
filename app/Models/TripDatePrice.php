<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class TripDatePrice extends Model
{
    use HasFactory;

    protected $table = 'trip_date_prices';

    protected $fillable = [
        'trip_date_id',
        'trip_price_category_id',
        'trip_package_id',
        'selling_price',
        'selling_type',
        'group_discount_type',
        'crossed_price',
        'has_group_discount'
    ];

    public function groupDiscounts(): MorphMany
    {
        return $this->morphMany(TripGroupDiscount::class, 'discountable');
    }

    public function priceCategory(): BelongsTo
    {
        return $this->belongsTo(TripPriceCategory::class,'trip_price_category_id');
    }

    public function tripDate(): BelongsTo
    {
        return $this->belongsTo(TripDate::class);
    }

    public function packages(){
        return $this->belongsToMany(TripPackage::class);
    }

    public function tripPackage(): BelongsTo
    {
        return $this->belongsTo(TripPackage::class);
    }
}
