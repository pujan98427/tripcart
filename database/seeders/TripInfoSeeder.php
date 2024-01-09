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
                'name' => 'Age Range',
                'slug' => 'age-range',
                'order' => 1,
                'icon' => 'child'
            ],
            [
                'name' => 'Destination',
                'slug' => 'destination',
                'order' => 2,
                'icon' => 'map-location'
            ],
            [
                'name' => 'Activities',
                'slug' => 'activities',
                'order' => 3,
                'icon' => 'person-hiking'
            ],
            [
                'name' => 'Best Seasons',
                'slug' => 'best-seasons',
                'order' => 4,
                'icon' => 'cloud-sun'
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
            [
                'name' => 'Accomodation',
                'slug' => 'accomodation',
                'order' => 7,
                'icon' => 'bed'
            ],
            [
                'name' => 'Transportation',
                'slug' => 'transportation',
                'order' => 8,
                'icon' => 'bus'
            ],
        ];

        array_walk($globalInfos, fn ($info) => TripInfo::create($info));
    }
}
