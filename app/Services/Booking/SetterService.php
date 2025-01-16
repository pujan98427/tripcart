<?php

namespace App\Services\Booking;

use App\Models\ExtraServiceItem;
use App\Models\TripPriceCategory;
use App\Models\TripRoomSetting;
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
            // logic to check if group discount is available or not
            $filteredDatePrice = static::$tripDatePrice
            ->filter(fn ($price) => $price->trip_price_category_id === (int) $category['category'])
            ->first();
            $filteredTripPrice = static::$tripPrice
                ->filter(fn ($price) => $price->trip_price_category_id === (int) $category['category'])
                ->first();
            $discountAmount = 0;

            // Check for group discounts in filtered date price or trip price
            $groupDiscounts = $filteredDatePrice?->groupDiscounts->count() ? $filteredDatePrice->groupDiscounts : ($filteredDatePrice->selling_price == $filteredTripPrice->selling_price ? $filteredTripPrice->groupDiscounts : []);
//            $sellingPrice   = (int) ($filteredDatePrice?->groupDiscounts->count() ? $filteredDatePrice->selling_price : $filteredTripPrice->selling_price);
            $sellingPrice   =  $filteredDatePrice->selling_price ?? $filteredTripPrice->selling_price;
            $crossedPrice = $filteredDatePrice->crossed_price;

            foreach ($groupDiscounts as $discount) {
//            for group range discount where group name is null
                if (is_null($discount->group_name) && (int) $category['quantity'] >= $discount->min_person && ($discount->max_person === null || (int) $category['quantity'] <= $discount->max_person)) {
                    if ($crossedPrice) {
                        $discountAmount = (int) $crossedPrice - (int) $discount->price;
                    }
                    break;
                }

                // for group size discount where group name is not null
                if (!is_null($discount->group_name) && !is_null(request()->query('group_size_title')) && ($discount->group_name == request()->query('group_size_title'))) {
                    if ($crossedPrice) {
                        $discountAmount = (int) $crossedPrice - (int) $discount->price;
                    }
                    break;
                }
            }



//            if there is no group discount, then calculate the discount based on the crossed price if available
            if (!$discountAmount && $crossedPrice) {
                $discountAmount = (int) $crossedPrice - (int) $sellingPrice;
            }

            static::$bookingAccounting->push([
                'accountable_id'   => (int) $category['category'],
                'accountable_type' => TripPriceCategory::class,
                'base_price'       => $category['price'] - $discountAmount,
                'discount_amount'  => $discountAmount,
                'quantity'         => (int) $category['quantity']
            ]);
        }

        return new static;
    }

    public static function setExtraAccounting(array|null $extras): static
    {
        if ($extras) {
            $extraSlugs = array_column($extras, 'extra');

            $persistedExtras = ExtraServiceItem::where('agency_id', static::$agencyId)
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
        return new static;
    }

    public static function setRoomAccounting(array|null $rooms, $trip_id): void
    {
        if ($rooms) {
            $globalRoomSettingSlugs = array_column($rooms, 'global');

            $tripRoomSettings = TripRoomSetting::query()
                ->join('global_room_settings', 'trip_room_settings.global_room_setting_id', '=', 'global_room_settings.id')
                ->select('trip_room_settings.id', 'global_room_settings.slug')
                ->where('trip_id', $trip_id)
                ->whereIn('slug', $globalRoomSettingSlugs)
                ->get();

            if (!static::$bookingAccounting instanceof Collection) {
                static::$bookingAccounting = collect();
            }

            foreach ($rooms as $room) {
                static::$bookingAccounting->push([
                    'accountable_id' => (int) $tripRoomSettings->where('slug', $room['global'])->first()->id,
                    'accountable_type' => TripRoomSetting::class,
                    'base_price' => $room['price'],
                    'quantity' => (int) $room['quantity']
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
