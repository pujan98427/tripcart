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
        static::createDefaultEmailTemplate($user);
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
            'trip' => 'tour',
            'destination' => 'destinations',
            'activity' => 'activities',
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
                'icon' => 'Easy',
                'description' => "The tour is easy and suitable for everyone, including children and older people. It does not require any skills in mountain climbing or traversing difficult terrain."
            ],
            [
                'title' => 'Medium',
                'slug' => 'medium',
                'icon' => 'Medium',
                'description' => "You need to have good physical condition and be in top form. You’ll also require the right clothes for weather conditions and food items such as snacks or lunch breaks from your hiking adventure; water is essential too! This type of activity takes time, so ensure you’re physically able to get enough rest before starting any tours."
            ],
            [
                'title' => 'Hard',
                'slug' => 'hard',
                'icon' => 'Hard',
                'description' => "Physical training before the tour should begin no later than 2 months before, as you will have a height of 3,000 meters above sea level and more. Hiking is from 6 km daily with an average pace that can be maintained for hours. It is important to have physical fitness & endurance. You will also need the right gear and clothes according to the weather."
            ],
        ];
        array_walk($globalDifficultyLevels, fn ($difficulty) => $user->difficulty_levels()->create($difficulty));
        return;
    }

    public static function createDefaultEmailTemplate($user): void
    {
        $globalEmailTemplates = [
            [
                'name' => 'Booking Confirmation',
                'subject' => 'Congrats Booking Confirmed',
                'body' => 'Booking Confirmation email is here',
                'is_scheduled' => false,
                'trigger' => 'booking',
                'trigger_timing' => 'after',
                'trigger_duration' => 1,
                'trigger_unit' => 'minute',
                'is_active' => true,
            ],
        ];
        array_walk($globalEmailTemplates, fn ($email_template) => $user->emailSequenceEmails()->create($email_template));
        return;
    }
}
