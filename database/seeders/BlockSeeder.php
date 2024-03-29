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
                'identifier' => 'hero',
                'layout_settings'=>json_encode(
                [
                    [
                        "type"=>"selection_option",
                        "text" => "Banner Type",
                        "name"=>"banner_type",
                        "options" => [
                            "image" => ["text" => "Image", "value" => null],
                            "video" => ["text" => "Video", "value" => null]
                        ],
                        "value"=>null       //url or image based on condition above
                    ],
                    [
                        "type"=>"text",
                        "name"=>"heading",
                        "text" => "Title",
                        "value" => null
                    ],
                    [
                        "name"=>"description",
                        "type"=>"description",
                        "text" => "Description",
                        "value" => null
                    ],
                    [
                        "type"=>"text",
                        "name"=>"button_label",
                        "text" => "Button Label",
                        "value" => null
                    ],
                    [
                        "type"=>"text",
                        "name"=>"button_url",
                        "text" => "Button URL",
                        "value" => null
                    ],
                    [
                        "type"=>"switch_toggle",
                        "name"=>"show_trip_search",
                        "text" => "Show Trip Search",
                        "value" => null,
                        "description" => "Enable this option to show the trip search"
                    ]
                ]),
                'style_settings'=>json_encode(
                [
                    [
                        "type"=>"selection_option",
                        "text" => "Alignment",
                        "name" => "alignment",
                        "value" => null,
                        "options" => [
                            "left" => ["text" => "Left", "value" => null],
                            "center" => ["text" => "Center", "value" => null],
                            "right" => ["text" => "Right", "value" => null]
                        ]
                    ],
                    [
                        "type"=>"slider",
                        "text" => "Font Size",
                        "name"=>"font_size",
                        "options" => [
                            "title" => ["text" => "Title", "value" => null, "default"=>20,"name"=>"heading"],
                            "description" => ["text" => "Description", "value" => null, "default"=>14,"name"=>"description"]
                        ]
                    ]
                ]),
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
