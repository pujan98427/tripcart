<?php

namespace Database\Seeders;

use App\Models\PageLayout;
use Illuminate\Database\Seeder;

class PageLayoutSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $pageLayouts = [
            [
                'name' => 'Default',
                'page_id' => 1,
                'code' => 'default_layout'
            ],
        ];

        array_walk($pageLayouts, fn($pageLayout) => PageLayout::create($pageLayout));
    }
}
