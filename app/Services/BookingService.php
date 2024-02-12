<?php


namespace App\Services;

use App\Models\Booking;
use App\Models\TripPriceCategory;
use Illuminate\Support\Collection;

class BookingService
{
    public static ?Collection $bookingAccounting = null;

    public static function setCategoryAccounting(array $categories, array $prices, array $quantities): static
    {
        static::$bookingAccounting = collect();
        foreach ($categories as $index => $category) {
            static::$bookingAccounting->push([
                'accountable_id' => $category,
                'accountable_type' => TripPriceCategory::class,
                'base_price' => $prices[$index],
                'quantity' => $quantities[$index]
            ]);
        }

        return new static;
    }

    public static function verifyDetails(): bool
    {
        return false;
    }

    public static function save(): Booking
    {
        return new Booking();
    }

    private static function bookkeeping(): void
    {

    }
}