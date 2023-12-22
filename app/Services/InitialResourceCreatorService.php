<?php

namespace App\Services;

use App\Models\Permalink;
use App\Models\TripActivity;
use App\Models\TripDestination;
use Illuminate\Support\Str;

class InitialResourceCreatorService {
    public static function initialResourceCreate($userId): void
    {
        static::createDestination($userId);
        static::createActivity($userId);
        static::createPermalink($userId);
    }

    /*
     * Helper functions
     */
    public static function createDestination($userId): void
    {
        for($i=1;$i<4;$i++){
            $name = fake()->unique()->city();
            TripDestination::create([
                'name' => $name,
                'slug' => Str::slug($name),
                'is_active' => 1,
                'user_id' => $userId,
            ]);
        }
        return;
    }

    public static function createActivity($userId): void
    {
        for($i=1;$i<4;$i++) {
            $name = fake()->unique()->company();
            TripActivity::create([
                'name' => $name,
                'slug' => Str::slug($name),
                'is_active' => 1,
                'user_id' => $userId,
            ]);
        }
        return ;
    }

    public static function createPermalink($userId): void
    {
        Permalink::create([
            'user_id' => $userId,
            'trip' => 'trip',
            'destination' => 'destination',
            'activity' => 'activity',
        ]);
        return;
    }
}

?>
