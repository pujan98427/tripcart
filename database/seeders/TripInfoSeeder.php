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
            ],
            [
                'name' => 'Maximum Altitude',
                'slug' => 'maximum-altitude',
                'order' => 2,
            ],
            [
                'name' => 'Grade',
                'slug' => 'grade',
                'order' => 3,
            ],
            [
                'name' => 'Start/Finish',
                'slug' => 'start-finish',
                'order' => 4,
            ],
            [
                'name' => 'Best Season',
                'slug' => 'best-season',
                'order' => 5,
            ],
            [
                'name' => 'Tour Type',
                'slug' => 'tour-type',
                'order' => 6,
            ],
            [
                'name' => 'Meals',
                'slug' => 'meals',
                'order' => 7,
            ],
            [
                'name' => 'Language',
                'slug' => 'language',
                'order' => 8,
            ],
            [
                'name' => 'Group Size',
                'slug' => 'group-size',
                'order' => 9,
            ],
        ];

        array_walk($globalInfos, fn ($info) => TripInfo::create($info));
    }
}
