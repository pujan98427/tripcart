<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

class PageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $pages = [
            [
                'name' => 'Home page',
                'identifier' => 'home',
            ]
            // [
            //     'name' => 'Blog page',
            //     'identifier' => 'blog',
            // ],
        ];

        array_walk($pages, fn($page) => Page::create($page));
    }
}
