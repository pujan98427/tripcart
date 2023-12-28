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
                'name' => 'Trip Duration',
                'slug' => 'trip-duration',
                'order' => 1,
                'icon' => 'plane-up'
            ],
            [
                'name' => 'Maximum Altitude',
                'slug' => 'maximum-altitude',
                'order' => 2,
                'icon' => 'mountain'
            ],
            [
                'name' => 'Best Season',
                'slug' => 'best-season',
                'order' => 5,
                'icon' => 'sun'
            ],
            [
                'name' => 'Tour Type',
                'slug' => 'tour-type',
                'order' => 6,
                'icon' => 'person-hiking'
            ],
            [
                'name' => 'Meals',
                'slug' => 'meals',
                'order' => 7,
                'icon' => 'utensils'
            ],
            [
                'name' => 'Language',
                'slug' => 'language',
                'order' => 8,
                'icon' => 'language'
            ],
            [
                'name' => 'Minimum Age',
                'slug' => 'minimum-age',
                'order' => 9,
                'icon' => 'child'
            ],
            [
                'name' => 'Maximum Age',
                'slug' => 'maximum-age',
                'order' => 10,
                'icon' => 'male'
            ],
            [
                'name' => 'Group Size',
                'slug' => 'group-size',
                'order' => 11,
                'icon' => 'people-group'
            ],
            [
                'name' => 'Activities',
                'slug' => 'activities',
                'order' => 12,
                'icon' => 'person-hiking'
            ],
            [
                'name' => 'Difficulty',
                'slug' => 'difficulty',
                'order' => 13,
                'icon' => ''
            ],
        ];

        array_walk($globalInfos, fn ($info) => TripInfo::create($info));
    }
}
