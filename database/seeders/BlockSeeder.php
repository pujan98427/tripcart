<?php

namespace Database\Seeders;

use App\Models\Block;
use Illuminate\Database\Seeder;

class BlockSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $blocks = [
            [
                'name' => 'Top Header',
                'type' => 'header',
                'identifier' => 'top_header'
            ],
            [
                'name' => 'Navigation',
                'type' => 'header',
                'identifier' => 'navigation'
            ],
            [
                'name' => 'Footer',
                'type' => 'footer',
                'identifier' => 'footer'
            ],
            [
                'name' => 'Hero',
                'type' => 'content',
                'identifier' => 'hero'
            ],
            [
                'name' => 'Popular Packages',
                'type' => 'content',
                'identifier' => 'popular_packages'
            ],
            [
                'name' => 'Tour Packages',
                'type' => 'content',
                'identifier' => 'tour_packages'
            ],
            [
                'name' => 'Feature Section',
                'type' => 'content',
                'identifier' => 'feature_section'
            ],
            [
                'name' => 'Destinations',
                'type' => 'content',
                'identifier' => 'destinations'
            ],
            [
                'name' => 'Trip Gallery',
                'type' => 'content',
                'identifier' => 'trip_gallery'
            ],
            [
                'name' => 'Activities',
                'type' => 'content',
                'identifier' => 'activities'
            ],
            [
                'name' => 'Call to action',
                'type' => 'content',
                'identifier' => 'call_to_action'
            ],
            [
                'name' => 'Blog',
                'type' => 'content',
                'identifier' => 'blog'
            ],
            [
                'name' => 'About',
                'type' => 'content',
                'identifier' => 'about'
            ],
            [
                'name' => 'Clients & Partners',
                'type' => 'content',
                'identifier' => 'clients_and_partners'
            ],
        ];

        array_walk($blocks, fn($block) => Block::create($block));
    }
}
