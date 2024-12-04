<?php

namespace Database\Seeders;

use App\Models\Agency;
use App\Models\GlobalRoomSetting;
use Illuminate\Database\Seeder;

class GlobalRoomSettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $settings = [
            [
                'room_type'    => 'Single',
                'slug'         => 'single',
                'no_of_guests' => 1,
                'description'  => 'A cozy room for one guest, ideal for solo travelers.',
                'status'       => 1,
            ],
            [
                'room_type'    => 'Twin',
                'slug'         => 'twin',
                'no_of_guests' => 2,
                'description'  => 'A room with two separate beds, perfect for friends or colleagues.',
                'status'       => 1,
            ],
            [
                'room_type'    => 'Double',
                'slug'         => 'double',
                'no_of_guests' => 2,
                'description'  => 'A room with one double bed, suitable for couples.',
                'status'       => 1,
            ],
            [
                'room_type'    => 'Triple',
                'slug'         => 'triple',
                'no_of_guests' => 3,
                'description'  => 'A spacious room for three guests, great for small groups or families.',
                'status'       => 0,
            ],
        ];

        foreach (Agency::query()->get() as $agency) {
            if (GlobalRoomSetting::query()->where("agency_id", $agency->id)->count() === 0) {
                array_walk($settings, function ($setting) use ($agency) {
                    $setting['agency_id'] = $agency->id;
                    GlobalRoomSetting::create($setting);
                });
            }
        }
    }
}
