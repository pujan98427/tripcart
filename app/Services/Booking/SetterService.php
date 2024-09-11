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
            $discountAmount = (int) $filteredDatePrice->crossed_price - (int) $filteredDatePrice->selling_price;

            if (!$filteredDatePrice->has_group_discount) {
                if ($filteredDatePrice->selling_price === $filteredTripPrice->selling_price) {
                    if ($filteredTripPrice->groupDiscounts->count()) {
                        foreach ($filteredTripPrice->groupDiscounts as $discount) {
                            if ((int) $category['quantity'] >= $discount->min_person && $discount->max_person === null) {
                                $discountAmount = (int) $filteredTripPrice->crossed_price - (int) $discount->price;
                            } else if ((int) $category['quantity'] >= $discount->min_person && (int) $category['quantity'] <= $discount->max_person) {
                                $discountAmount = (int) $filteredTripPrice->crossed_price - (int) $discount->price;
                            } else {
                                $discountAmount = (int) $filteredDatePrice->crossed_price - (int) $filteredDatePrice->selling_price;
                            }
                        }
                    }
                } else {
                    $discountAmount = (int) $filteredDatePrice->crossed_price - (int) $filteredDatePrice->selling_price;
                    if ($filteredTripPrice->groupDiscounts->count()) {
                        foreach ($filteredTripPrice->groupDiscounts as $discount) {
                            if ((int) $category['quantity'] >= $discount->min_person && $discount->max_person === null) {
                                $discountAmount = (int) $filteredTripPrice->crossed_price - (int) $discount->price;
                            } else if ((int) $category['quantity'] >= $discount->min_person && (int) $category['quantity'] <= $discount->max_person) {
                                $discountAmount = (int) $filteredTripPrice->crossed_price - (int) $discount->price;
                            } else {
                                $discountAmount = (int) $filteredDatePrice->crossed_price - (int) $filteredDatePrice->selling_price;
                            }
                        }
                    }
                }
            }

            if ($filteredDatePrice->groupDiscounts->count()) {
                foreach ($filteredDatePrice->groupDiscounts as $discount) {
                    if ((int) $category['quantity'] >= $discount->min_person && $discount->max_person === null) {
                        $discountAmount = (int) $filteredDatePrice->crossed_price - (int) $discount->price;
                    } else if ((int) $category['quantity'] >= $discount->min_person && (int) $category['quantity'] <= $discount->max_person) {
                        $discountAmount = (int) $filteredDatePrice->crossed_price - (int) $discount->price;
                    } else {
                        $discountAmount = (int) $filteredDatePrice->crossed_price - (int) $discount->price;
                    }
                }
            }
            static::$bookingAccounting->push([
                'accountable_id' => (int) $category['category'],
                'accountable_type' => TripPriceCategory::class,
                'base_price' => $category['price'],
                'discount_amount' => $discountAmount,
                'quantity' => (int) $category['quantity']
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
