<?php

namespace Database\Seeders;

use App\Models\TripInfo;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TripInfoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $globalInfos = [
            [
                'name' => 'Duration',
                'slug' => 'duration',
                'order' => 1,
                'icon' => 'clock'
            ],[
                'name' => 'Age Range',
                'slug' => 'age-range',
                'order' => 2,
                'icon' => 'child'
            ],
            [
                'name' => 'Destination',
                'slug' => 'destination',
                'order' => 3,
                'icon' => 'map-location'
            ],
            [
                'name' => 'Activities',
                'slug' => 'activities',
                'order' => 4,
                'icon' => 'person-hiking'
            ],
            [
                'name' => 'Group Size',
                'slug' => 'group-size',
                'order' => 5,
                'icon' => 'people-group'
            ],
            [
                'name' => 'Difficulty',
                'slug' => 'difficulty',
                'order' => 6,
                'icon' => ''
            ],
        ];

        array_walk($globalInfos, fn ($info) => TripInfo::create($info));
    }
}
