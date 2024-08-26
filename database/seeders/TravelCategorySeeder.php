<?php

namespace Database\Seeders;

use App\Models\TravelCategory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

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
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        TravelCategory::truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $categories = [
            [
                'title' => 'City Tours',
                'slug' => 'city-tours',
                'disabled' => 0,
            ],
            [
                'title' => 'Cruises',
                'slug' => 'cruises',
                'disabled' => 0,
            ],
            [
                'title' => 'Cultural Experiences',
                'slug' => 'cultural-experiences',
                'disabled' => 0,
            ],

            [
                'title' => 'Food and Culinary Tours',
                'slug' => 'food-and-culinary-tours',
                'disabled' => 0,
            ],
            [
                'title' => 'Historical Tours',
                'slug' => 'historical-tours',
                'disabled' => 0,
            ],
            [
                'title' => 'Hiking, Trekking, and Mountaineering',
                'slug' => 'hiking-trekking-and-mountaineering',
                'disabled' => 0,
            ],
            [
                'title' => 'Safari and Wildlife',
                'slug' => 'safari-and-wildlife',
                'disabled' => 0,
            ],
            [
                'title' => 'Water Activities',
                'slug' => 'water-activities',
                'disabled' => 0,
            ],
            [
                'title' => 'Other',
                'slug' => 'other',
                'disabled' => 0,
            ],
        ];

        collect($categories)->each(fn($category) => TravelCategory::create($category));
    }
}
