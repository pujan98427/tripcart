<?php

namespace Database\Seeders;

use App\Models\PageLayout;
use Illuminate\Database\Seeder;

class BlogDefaultPageLayoutSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $pageLayouts = [
            [
                'name' => 'Blog Default',
                'page_id' => 2,
                'identifier' => 'blog_default_layout'
            ],
        ];

        array_walk($pageLayouts, fn($pageLayout) => PageLayout::create($pageLayout));

        $blogPageBlockLayouts = [1, 2, 12, 3];

        /** @var PageLayout $blogDefaultPageLayout */
        $blogDefaultPageLayout = PageLayout::whereIdentifier('blog_default_layout')->first();

        $blogDefaultPageLayout->blockLayouts()->attach($blogPageBlockLayouts);
    }
}
