<?php


namespace App\Services\Booking;

use App\Models\Booking;

class BookingService extends SetterService
{
    public static function verifyDetails(string $total): bool
    {
        $amount = 0;
        $discount = 0;

//        static::$bookingAccounting->each(function ($account) {
//            static::$tripDatePrice->each(function ($datePrice) use ($account) {
//                if ($account['accountable_id'] !== $datePrice->trip_price_category)
//            });
//        });

        return true;
    }

    public static function save(): Booking
    {
        return new Booking();
    }

    private static function bookkeeping(): void
    {

    }

    private static function travellers(): void
    {

    }
}