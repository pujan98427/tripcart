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
        $categories = [
            [
                'title' => 'Hotel consolidator',
                'slug' => 'hotel-consolidator',
                'disabled' => 0,
            ],
            [
                'title' => 'Tour guide',
                'slug' => 'tour-guide',
                'disabled' => 0,
            ],
            [
                'title' => 'Tour operator',
                'slug' => 'tour-operator',
                'disabled' => 0,
            ]
        ];

        array_walk($categories, fn ($category) => TravelCategory::create($category));
    }
}
