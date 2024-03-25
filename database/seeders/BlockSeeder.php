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
                'type' => 'header'
            ],
            [
                'name' => 'Navigation',
                'type' => 'header',
            ],
            [
                'name' => 'Footer',
                'type' => 'footer'
            ],
            [
                'name' => 'Hero',
                'type' => 'content',
            ],
            [
                'name' => 'Popular Packages',
                'type' => 'content',
            ],
            [
                'name' => 'Tour Packages',
                'type' => 'content',
            ],
            [
                'name' => 'Feature Section',
                'type' => 'content',
            ],
            [
                'name' => 'Destinations',
                'type' => 'content',
            ],
            [
                'name' => 'Trip Gallery',
                'type' => 'content',
            ],
            [
                'name' => 'Activities',
                'type' => 'content',
            ],
            [
                'name' => 'Call to action',
                'type' => 'content',
            ],
            [
                'name' => 'Blog',
                'type' => 'content',
            ],
            [
                'name' => 'About',
                'type' => 'content',
            ],
            [
                'name' => 'Clients & Partners',
                'type' => 'content',
            ],
        ];

        array_walk($blocks, fn($block) => Block::create($block));
    }
}
