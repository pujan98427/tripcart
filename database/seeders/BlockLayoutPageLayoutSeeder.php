<?php

namespace Database\Seeders;

use App\Models\PageLayout;
use Illuminate\Database\Seeder;

class BlockLayoutPageLayoutSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $pageBlockLayouts = [1, 2, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 3];

        /** @var PageLayout $defaultPageLayout */
        $defaultPageLayout = PageLayout::find(1)->first();

        $defaultPageLayout->blockLayouts()->attach($pageBlockLayouts);
    }
}
