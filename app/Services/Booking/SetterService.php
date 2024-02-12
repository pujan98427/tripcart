<?php

namespace App\Services\Booking;

use App\Models\TripDatePrice;
use App\Models\TripPrice;
use App\Models\TripPriceCategory;
use Illuminate\Support\Collection;

class SetterService
{
    public static ?Collection $bookingAccounting = null;

    public static ?TripDatePrice $tripDatePrice = null;

    public static ?TripPrice $tripPrice = null;

    public static ?int $userId = null;

    public static array $travellers = [];

    public static function setCategoryAccounting(array $categories): static
    {
        static::$bookingAccounting = collect();

        foreach ($categories as $category) {
            static::$bookingAccounting->push([
                'accountable_id' => $category['category'],
                'accountable_type' => TripPriceCategory::class,
                'base_price' => $category['price'],
                'quantity' => $category['quantity']
            ]);
        }

        return new static;
    }

    public static function setTraveller(array $travellers): void
    {
        static::$travellers = $travellers;
    }

    public static function setTripPrice(TripPrice $price): void
    {
        static::$tripPrice = $price;
    }

    public static function setTripDatePrice(TripDatePrice $price): void
    {
        static::$tripDatePrice = $price;
    }

    public static function setUserId(int $id): void
    {
        static::$userId = $id;
    }
}