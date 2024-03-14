<?php

namespace Database\Seeders;

use App\Models\PageLayout;
use Illuminate\Database\Seeder;

class PageLayoutBlockLayoutSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
//        $pageBlockLayouts = [
//            [
//                'page_layout_id' => 1,
//                'block_layout_id' => 1
//            ],
//            [
//                'page_layout_id' => 1,
//                'block_layout_id' => 2
//            ],
//            [
//                'page_layout_id' => 1,
//                'block_layout_id' => 5
//            ],
//            [
//                'page_layout_id' => 1,
//                'block_layout_id' => 7
//            ],
//            [
//                'page_layout_id' => 1,
//                'block_layout_id' => 10
//            ],
//            [
//                'page_layout_id' => 1,
//                'block_layout_id' => 12
//            ],
//            [
//                'page_layout_id' => 1,
//                'block_layout_id' => 11
//            ],
//            [
//                'page_layout_id' => 1,
//                'block_layout_id' => 3
//            ],
//        ];

        $pageBlockLayouts = [
            [
                'block_id' => 1
            ],
            [
                'block_id' => 2
            ],
            [
                'block_id' => 5
            ],
            [
                'block_id' => 7
            ],
            [
                'block_id' => 10
            ],
            [
                'block_id' => 12
            ],
            [
                'block_id' => 11
            ],
            [
                'block_id' => 3
            ],
        ];

        $pageBlockLayouts = [1, 2, 5, 7, 10, 12, 11, 3];

        /** @var PageLayout $defaultPageLayout */
        $defaultPageLayout = PageLayout::find(1)->first();

        $defaultPageLayout->blockLayouts()->attach($pageBlockLayouts);
//        dd($defaultPageLayout);
//        array_walk($pageBlockLayouts, fn($pageBlockLayout) => PageLayoutBlockLayout::create($pageBlockLayout));
    }
}
