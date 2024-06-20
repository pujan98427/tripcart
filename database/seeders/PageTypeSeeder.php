<?php

namespace Database\Seeders;

use App\Models\Page;
use App\Models\SeoPageType;
use Illuminate\Database\Seeder;

class PageTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $pages = [
            [
                'title'      => 'Destination',
                'identifier' => 'destination',
            ],
            [
                'title'      => 'Activity',
                'identifier' => 'activity',
            ]
        ];

        array_walk($pages, fn($page) => SeoPageType::create($page));
    }
}
