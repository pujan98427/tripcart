<?php

namespace App\Services\Booking;

use App\Models\ExtraServiceItem;
use App\Models\TripPriceCategory;
use Illuminate\Support\Collection;

class SetterService
{
    public static ?Collection $bookingAccounting = null;

    public static ?Collection $tripDatePrice = null;

    public static ?Collection $tripPrice = null;

    public static ?int $userId = null;
    public static ?int $agencyId = null;

    public static array $travellers = [];

    public static function setCategoryAccounting(array $categories): static
    {
        static::$bookingAccounting = collect();

        foreach ($categories as $category) {
            static::$bookingAccounting->push([
                'accountable_id' => (int) $category['category'],
                'accountable_type' => TripPriceCategory::class,
                'base_price' => $category['price'],
                'discount_amount' => $category['categoryDiscountAmount'],
                'quantity' => (int) $category['quantity']
            ]);
        }

        return new static;
    }

    public static function setExtraAccounting(array|null $extras): void
    {
        if ($extras) {
            $extraSlugs = array_column($extras, 'extra');

            $persistedExtras = ExtraServiceItem::where('user_id', static::$userId)
                ->whereIn('slug', $extraSlugs)
                ->get(['id', 'slug'])
                ->mapWithKeys(function ($e) {
                    return [$e->slug => $e->id];
                });

            if (!static::$bookingAccounting instanceof Collection) {
                static::$bookingAccounting = collect();
            }

            foreach ($extras as $extra) {
                static::$bookingAccounting->push([
                    'accountable_id' => (int) $persistedExtras[$extra['extra']],
                    'accountable_type' => ExtraServiceItem::class,
                    'base_price' => $extra['price'],
                    'quantity' => (int) $extra['quantity']
                ]);
            }
        }
    }

    public static function setTraveller(array $travellers): void
    {
        static::$travellers = $travellers;
    }

    public static function setTripPrice(Collection $price): void
    {
        static::$tripPrice = $price;
    }

    public static function setTripDatePrice(Collection $price): void
    {
        static::$tripDatePrice = $price;
    }

    public static function setUserId(int $id): void
    {
        static::$userId = $id;
    }

    public static function setAgencyId(int $id): void
    {
        static::$agencyId = $id;
    }
}
