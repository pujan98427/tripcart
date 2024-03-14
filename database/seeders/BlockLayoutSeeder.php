<?php

namespace Database\Seeders;

use App\Models\BlockLayout;
use Illuminate\Database\Seeder;

class BlockLayoutSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $blockLayouts = [
            [
                'name' => 'Default',
                'block_id' => 1,
                'code' => 'top_header_default'
            ],
            [
                'name' => 'Default',
                'block_id' => 2,
                'code' => 'navigation_default'
            ],
            [
                'name' => 'Default',
                'block_id' => 3,
                'code' => 'top_footer_default'
            ],
            [
                'name' => 'Default',
                'block_id' => 4,
                'code' => 'info_footer_default'
            ],
            [
                'name' => 'Default',
                'block_id' => 5,
                'code' => 'hero_default'
            ],
            [
                'name' => 'Default',
                'block_id' => 6,
                'code' => 'trip_collection_1_default'
            ],
            [
                'name' => 'Default',
                'block_id' => 7,
                'code' => 'trip_collection_2_default'
            ],
            [
                'name' => 'Default',
                'block_id' => 8,
                'code' => 'featured_services_default'
            ],
            [
                'name' => 'Default',
                'block_id' => 9,
                'code' => 'about_default'
            ],
            [
                'name' => 'Default',
                'block_id' => 10,
                'code' => 'destinations_default'
            ],
            [
                'name' => 'Default',
                'block_id' => 11,
                'code' => 'gallery_default'
            ],
            [
                'name' => 'Default',
                'block_id' => 12,
                'code' => 'activities_default'
            ],
            [
                'name' => 'Default',
                'block_id' => 13,
                'code' => 'call_to_action_default'
            ],
            [
                'name' => 'Default',
                'block_id' => 14,
                'code' => 'blog_default'
            ],
            [
                'name' => 'Default',
                'block_id' => 15,
                'code' => 'clients_and_partners_default'
            ],
        ];

        array_walk($blockLayouts, fn($blockLayout) => BlockLayout::create($blockLayout));
    }
}
