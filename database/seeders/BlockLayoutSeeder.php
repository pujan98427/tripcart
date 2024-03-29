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
                'name' => 'Header Default',
                'block_id' => 1,
                'identifier' => 'header_default'
            ],
            [
                'name' => 'Footer Default',
                'block_id' => 2,
                'identifier' => 'footer_default'
            ],
            [
                'name' => 'Hero Default',
                'block_id' => 3,
                'identifier' => 'hero_default'
            ],
            [
                'name' => 'Popular Packages Default',
                'block_id' => 4,
                'identifier' => 'popular_packages_default'
            ],
            [
                'name' => 'Tour Packages Default',
                'block_id' => 5,
                'identifier' => 'tour_packages_default'
            ],
            [
                'name' => 'Feature Section Default',
                'block_id' => 6,
                'identifier' => 'feature_section_default'
            ],
            [
                'name' => 'Destinations Default',
                'block_id' => 7,
                'identifier' => 'destinations_default'
            ],
            [
                'name' => 'Trip Gallery Default',
                'block_id' => 8,
                'identifier' => 'trip_gallery_default'
            ],
            [
                'name' => 'Activities Default',
                'block_id' => 9,
                'identifier' => 'activities_default'
            ],
            [
                'name' => 'Call to action Default',
                'block_id' => 10,
                'identifier' => 'call_to_action_default'
            ],
            [
                'name' => 'Blog Default',
                'block_id' => 11,
                'identifier' => 'blog_default'
            ],
            [
                'name' => 'About Default',
                'block_id' => 12,
                'identifier' => 'about_default'
            ],
            [
                'name' => 'Clients & Partners Default',
                'block_id' => 13,
                'identifier' => 'clients_and_partners_default'
            ],
        ];

        array_walk($blockLayouts, fn($blockLayout) => BlockLayout::create($blockLayout));
    }
}
