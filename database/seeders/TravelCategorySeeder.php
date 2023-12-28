<?php

namespace Database\Seeders;

use App\Models\TravelCategory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TravelCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        /**
         * General should be shown on the top
         * @link https://docs.google.com/spreadsheets/d/1G7JjpsC_vd99fLfdaHDwGWq0LAhBr85Jtf2r0v-FRBM
         */
        $categories = [
            [
                'title' => 'Trekking, Hiking and Mountaineering',
                'slug' => 'trekking-hiking-and-mountaineering',
                'disabled' => 0,
            ],
            [
                'title' => 'Tours',
                'slug' => 'tours',
                'disabled' => 0,
            ],
            [
                'title' => 'Cruises',
                'slug' => 'cruises',
                'disabled' => 0,
            ],
            [
                'title' => 'Water Activities',
                'slug' => 'water-activities',
                'disabled' => 0,
            ],
            [
                'title' => 'Outdoor and Sports Activities',
                'slug' => 'outdoor-and-sports-activities',
                'disabled' => 0,
            ],
            [
                'title' => 'Cultural Experience',
                'slug' => 'cultural-experience',
                'disabled' => 0,
            ],
            [
                'title' => 'Safari and Wildlifes',
                'slug' => 'safari-and-wildlifes',
                'disabled' => 0,
            ],
            [
                'title' => 'Health, Spa and Wellness',
                'slug' => 'health-spa-and-wellness',
                'disabled' => 0,
            ],
            [
                'title' => 'Festivals and Events',
                'slug' => 'festivals-and-events',
                'disabled' => 0,
            ],
            [
                'title' => 'Food & Culinary',
                'slug' => 'food-and-culinary',
                'disabled' => 0,
            ]
        ];

        TravelCategory::create([
            'title' => 'General',
            'slug' => 'aaa-general',
            'disabled' => 0
        ]);

        collect($categories)->sortBy('title')->each(fn ($category) => TravelCategory::create($category));
    }
}
