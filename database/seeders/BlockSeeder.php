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
                'is_sub_type' => true,
            ],
            [
                'name' => 'Top Footer',
                'type' => 'footer'
            ],
            [
                'name' => 'Info Footer',
                'type' => 'footer',
                'is_sub_type' => true,
            ],
            [
                'name' => 'Hero',
                'type' => 'content',
            ],
            [
                'name' => 'Trip Collection 1',
                'type' => 'content',
            ],
            [
                'name' => 'Trip Collection 2',
                'type' => 'content',
            ],
            [
                'name' => 'Featured Services',
                'type' => 'content',
            ],
            [
                'name' => 'About',
                'type' => 'content',
            ],
            [
                'name' => 'Destinations',
                'type' => 'content',
            ],
            [
                'name' => 'Gallery',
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
                'name' => 'Clients & Partners',
                'type' => 'content',
            ],
        ];

        array_walk($blocks, fn($block) => Block::create($block));
    }
}
