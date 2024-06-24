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
                'name' => 'Tour Packages Default',
                'block_id' => 4,
                'identifier' => 'tour_packages_default'
            ],
            [
                'name' => 'Feature Section Default',
                'block_id' => 5,
                'identifier' => 'feature_section_default'
            ],
            [
                'name' => 'Destinations Default',
                'block_id' => 6,
                'identifier' => 'destinations_default'
            ],
            // [
            //     'name' => 'Trip Gallery Default',
            //     'block_id' => 7,
            //     'identifier' => 'trip_gallery_default'
            // ],
            [
                'name' => 'Activities Default',
                'block_id' => 8,
                'identifier' => 'activities_default'
            ],
            [
                'name' => 'Call to action Default',
                'block_id' => 9,
                'identifier' => 'call_to_action_default'
            ],
            [
                'name' => 'Blog Default',
                'block_id' => 10,
                'identifier' => 'blog_default'
            ],
            [
                'name' => 'About Default',
                'block_id' => 11,
                'identifier' => 'about_default'
            ],
            [
                'name' => 'Clients & Partners Default',
                'block_id' => 12,
                'identifier' => 'clients_and_partners_default'
            ],
            [
                'name' => 'Top Footer Default',
                'block_id' => 13,
                'identifier' => 'top_footer_default'
            ],
            [
                'name' => 'Mid Footer Default',
                'block_id' => 14,
                'identifier' => 'mid_footer_default'
            ],
            //dummy: for testing purposes
            [
                'name' => 'About One',
                'block_id' => 11,
                'identifier' => 'about_one'
            ],
            [
                'name' => 'About Two',
                'block_id' => 11,
                'identifier' => 'about_two'
            ],
            [
                'name' => 'Blog One',
                'block_id' => 10,
                'identifier' => 'blog_one'
            ],

            [
                'name' => 'Activities One',
                'block_id' => 8,
                'identifier' => 'activities_one'
            ],
            [
                'name' => 'Destinations One',
                'block_id' => 6,
                'identifier' => 'destinations_one'
            ],
            [
                'name' => 'Destinations Two',
                'block_id' => 6,
                'identifier' => 'destinations_two'
            ],
            [
                'name' => 'Tour Packages One',
                'block_id' => 4,
                'identifier' => 'tour_packages_one'
            ],
            [
                'name' => 'Tour Packages Two',
                'block_id' => 4,
                'identifier' => 'tour_packages_two'
            ],
            [
                'name' => 'Tour Packages Three',
                'block_id' => 4,
                'identifier' => 'tour_packages_three'
            ],
            [
                'name' => 'Header One',
                'block_id' => 1,
                'identifier' => 'header_one'
            ],
            [
                'name' => 'Header Two',
                'block_id' => 1,
                'identifier' => 'header_two'
            ],
            [
                'name' => 'Header Three',
                'block_id' => 1,
                'identifier' => 'header_three'
            ],
            [
                'name' => 'Header Four',
                'block_id' => 1,
                'identifier' => 'header_four'
            ],
            [
                'name' => 'Top Footer One',
                'block_id' => 13,
                'identifier' => 'top_footer_one'
            ],
            [
                'name' => 'Top Footer Two',
                'block_id' => 13,
                'identifier' => 'top_footer_two'
            ],
            [
                'name' => 'Mid Footer One',
                'block_id' => 14,
                'identifier' => 'mid_footer_one'
            ],
            [
                'name' => 'Mid Footer Two',
                'block_id' => 14,
                'identifier' => 'mid_footer_two'
            ],

        ];

        array_walk($blockLayouts, fn($blockLayout) => BlockLayout::create($blockLayout));
    }
}
