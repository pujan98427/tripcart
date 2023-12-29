<?php

namespace App\Services;

use App\Models\TripInfo;
use Illuminate\Support\Str;

class InitialResourceCreatorService
{
    public static function initialResourceCreate($user): void
    {
        static::createDestination($user);
        static::createActivity($user);
        static::createSeo($user);
        static::createTripInfo($user);
        static::createDifficultyLevel($user);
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

    public static function createSeo($user): void
    {
        $user->seo()->create([
            'trip' => 'trip',
            'destination' => 'destination',
            'activity' => 'activity',
            'is_breadcrumb_enabled' => 1,
            'breadcrumb_separator' => 'chevron_right',
            'homepage_label' => null,
            'is_trip_schema_enabled' => 1,
            'is_post_schema_enabled' => 1,
            'is_faq_schema_enabled' => 1,
        ]);
        return;
    }

    public static function createDifficultyLevel($user): void
    {
        $globalDifficultyLevels = [
            [
                'title' => 'Easy',
                'slug' => 'easy',
                'icon' => 'easy-icon',
                'description' => 'Browse through our collection of tour packages and embark on an adventure of a lifetime. Let Travel Engine be your companion in crafting remarkable travel experiences!'
            ],
            [
                'title' => 'Medium',
                'slug' => 'medium',
                'icon' => 'medium-icon',
                'description' => 'Browse through our collection of tour packages and embark on an adventure of a lifetime. Let Travel Engine be your companion in crafting remarkable travel experiences!'
            ],
            [
                'title' => 'Hard',
                'slug' => 'hard',
                'icon' => 'hard-icon',
                'description' => 'Browse through our collection of tour packages and embark on an adventure of a lifetime. Let Travel Engine be your companion in crafting remarkable travel experiences!'
            ],
        ];
        array_walk($globalDifficultyLevels, fn ($difficulty) => $user->difficulty_levels()->create($difficulty));
        return;
    }
}
