<?php

namespace Database\Seeders;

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
            ],
            [
                'title'      => 'Home Page',
                'identifier' => 'home',
            ],
            [
                'title'      => 'Account',
                'identifier' => 'account',
            ]
        ];

        array_walk($pages, fn($page) => SeoPageType::updateOrCreate(['identifier' => $page["identifier"]], $page));
    }
}
