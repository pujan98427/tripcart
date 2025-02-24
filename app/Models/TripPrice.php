<?php

namespace App\Models;

use App\Enums\GroupDiscountType;
use App\Traits\Cacheable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class TripPrice extends Model
{
    use HasFactory, Cacheable;

    protected $table = 'trip_prices';

    protected $fillable = [
        'trip_id',
        'trip_price_category_id',
        'trip_package_id',
        'selling_price',
        'selling_type',
        'crossed_price',
        'is_default',
        'min_pax',
        'max_pax',
        'has_group_discount',
        'group_discount_type',
    ];

    public function groupDiscounts(): MorphMany
    {
        return $this->morphMany(TripGroupDiscount::class, 'discountable');
    }

    public function TripPriceCategory(): BelongsTo
    {
        return $this->belongsTo(TripPriceCategory::class);
    }

    public function Trip(): BelongsTo
    {
        return $this->belongsTo(Trip::class);
    }

    public function groupSizeTitles()
    {
        return $this->group_discount_type === GroupDiscountType::GROUP_SIZE_DISCOUNT->value ? $this->groupDiscounts->pluck('group_name')->map(function (
            $groupDiscount,
            $key
        ) {
            return [
                'group_name' => $groupDiscount,
                'current'    => $key === 0,
            ];
        })->toArray() : [];
    }

    public function tripPackage(): BelongsTo
    {
        return $this->belongsTo(TripPackage::class);
    }
}
