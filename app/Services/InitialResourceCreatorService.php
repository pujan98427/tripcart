<?php

namespace App\Services;

use App\Models\Permalink;
use App\Models\CustomTripInfo;
use App\Models\TripActivity;
use App\Models\TripDestination;
use App\Models\TripInfo;
use Illuminate\Support\Str;

class InitialResourceCreatorService
{
    public static function initialResourceCreate($user): void
    {
        static::createDestination($user);
        static::createActivity($user);
        static::createPermalink($user);
        static::createTripInfo($user);
    }

    /*
     * Helper functions
     */
    public static function createDestination($user): void
    {
        $globalDestinations = [
            [
                'name' => 'Nepal',
                'slug' => 'nepal',
                'is_active' => 1
            ],
        ];
        array_walk($globalDestinations, fn ($destination) => $user->destinations()->create($destination));
        return;
    }

    public static function createActivity($user): void
    {
        $globalActivities = [
            [
                'name' => 'Mountaineering',
                'slug' => 'mountaineering',
                'is_active' => 1
            ],
        ];
        array_walk($globalActivities, fn ($activity) => $user->activities()->create($activity));
        return;
    }

    public static function createTripInfo($user): void
    {
        $globalInfos = TripInfo::get();
        foreach ($globalInfos as $info) {
            $user->custom_trip_infos()->create([
                'name' => $info->name,
                'slug' => Str::slug($info->name),
                'order' => $info->order,
                'icon' => $info->icon
            ]);
        }
        return;
    }

    public static function createPermalink($user): void
    {
        $user->permalinks()->create([
            'trip' => 'trip',
            'destination' => 'destination',
            'activity' => 'activity',
        ]);
        return;
    }
}
