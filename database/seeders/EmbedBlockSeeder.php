<?php

namespace Database\Seeders;

use App\Models\Block;
use App\Models\BlockLayout;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EmbedBlockSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $blocks = [
            [
                'name' => 'HTML Block',
                'type' => 'content',
                'identifier' => 'blocks',
                'layout_settings'=>json_encode(
                    [
                        [
                            "type"=>"description",
                            "text" => "HTML Block",
                            "name"=>"html_block",
                            "value"=>'',
                            "classes"=>'border-b my-4',
                        ],
                    ]
                ),
                'style_settings'=>json_encode(
                    [
                        [
                            "type"=>"slider",
                            "text" => "Spacing",
                            "name"=>"spacing",
                            "options" => [
                                "top" => ["text" => "Top", "value" => 96, "default"=>96,"name"=>"top"],
                                "bottom" => ["text" => "Bottom", "value" => 96, "default"=>96,"name"=>"bottom"]
                            ],
                            "classes"=>'border-b my-4',
                        ],
                        [
                            "name"=>"custom_css",
                            "type"=>"custom_css",
                            "text" => "Custom CSS",
                            "value" => null,
                            "classes"=>'',
                        ],
                    ]
                ),
            ],
        ];

        array_walk($blocks, fn($block) => Block::create($block));
        $blockLayouts = [
        [
            'name' => 'HTML Block Default',
            'block_id' =>31,
            'identifier' => 'html_block_default'
        ],
        ];

        array_walk($blockLayouts, fn($blockLayout) => BlockLayout::create($blockLayout));
    }
}
