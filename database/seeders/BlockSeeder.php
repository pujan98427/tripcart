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
                'name' => 'Header',
                'type' => 'header',
                'identifier' => 'header'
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
                        "value"=>'image',       //url or image based on condition above
                        "classes"=>'border-b my-4',
                    ],
                    [
                        "type"=>"text",
                        "name"=>"heading",
                        "text" => "Title",
                        "value" => null,
                        "classes"=>'my-2',
                    ],
                    [
                        "name"=>"description",
                        "type"=>"description",
                        "text" => "Description",
                        "value" => null,
                        "classes"=>'border-b my-4',
                    ],
                    [
                        "type"=>"text",
                        "name"=>"button_label",
                        "text" => "Button Label",
                        "value" => null,
                        "classes"=>'my-2',
                    ],
                    [
                        "type"=>"text",
                        "name"=>"button_url",
                        "text" => "Button URL",
                        "value" => null,
                        "classes"=>'border-b my-4',
                    ],
                    [
                        "type"=>"switch_toggle",
                        "name"=>"show_trip_search",
                        "text" => "Show Trip Search",
                        "value" => true,
                        "description" => "Enable this option to show the trip search",
                        "classes"=>'border-b my-4',
                    ]
                ]),
                'style_settings'=>json_encode(
                [
                    [
                        "type"=>"selection_option",
                        "text" => "Alignment",
                        "name" => "alignment",
                        "value" => "left",
                        "options" => [
                            "left" => ["text" => "Left", "value" => null],
                            "center" => ["text" => "Center", "value" => null],
                            "right" => ["text" => "Right", "value" => null]
                        ],
                        "classes"=>'border-b my-4',
                    ],
                    [
                        "type"=>"slider",
                        "text" => "Font Size",
                        "name"=>"font_size",
                        "options" => [
                            "title" => ["text" => "Title", "value" => 20, "default"=>20,"name"=>"heading"],
                            "description" => ["text" => "Description", "value" => 14, "default"=>14,"name"=>"description"]
                        ],
                        "classes"=>'border-b my-4',
                    ]
                ]),
            ],
            [
                'name' => 'Tour Packages',
                'type' => 'content',
                'identifier' => 'tour_packages',
                'layout_settings'=>json_encode(
                    [
                        [
                            "type"=>"text",
                            "name"=>"title",
                            "text" => "Title",
                            "value" => null,
                            "classes"=>'my-2',
                        ],
                        [
                            "type"=>"description",
                            "name"=>"description",
                            "text" => "Description",
                            "value" => null,
                            "classes"=>'border-b my-4',
                        ],
                        [
                            "type"=>"slider",
                            "name"=>"no_of_trips",
                            "text" => "No of Trips",
                            "value"=>6,
                            "default"=>6,
                            "classes"=>' my-4',
                        ],
                        [
                            "type"=>"select",
                            "name"=>"trips_filter",
                            "text" => "Trips Filter",
                            "value"=>"based_on_discount",
                            "options"=>[
                                "based_on_discount",
                                "custom"
                            ],
                            "trips_id"=>null,
                            "classes"=>'border-b my-4',
                        ],
                        [
                            "type"=>"text",
                            "name"=>"button_label",
                            "text" => "Button Label",
                            "value" => null,
                            "classes"=>' my-2',
                        ],
                        [
                            "type"=>"text",
                            "name"=>"button_url",
                            "text" => "Button URL", 
                            "value" => null,
                            "classes"=>'border-b my-4',
                        ],
                    ]
                ),
                'style_settings'=>json_encode(
                    [
                        [
                            "type"=>"selection_option",
                            "text" => "Button Type",
                            "name" => "button_type",
                            "value" => "ghost",
                            "options" => [
                                "filled" => ["text" => "Filled", "value" => null],
                                "ghost" => ["text" => "Ghost", "value" => null],
                            ],
                            "classes"=>'border-b my-4',
                        ],
                        [
                            "type"=>"color_picker",
                            "text" => "Background Color",
                            "name"=>"background_color",
                            "value"=>null,
                            "default"=>"#ffffff",
                            "classes"=>' py-2 ',
                        ],
                        [
                            "type"=>"color_picker",
                            "text" => "Discount Batch",
                            "name"=>"discount_batch",
                            "value"=>null,
                            "default"=>"#ffffff",
                            "classes"=>'border-b my-4',
                        ]
                    ]
                )
            ],
            [
                'name' => 'Feature Section',
                'type' => 'content',
                'identifier' => 'feature_section',
                'layout_settings'=>json_encode(
                    [
                        [
                            "type"=>"text",
                            "name"=>"heading",
                            "text" => "Title",
                            "value" => null,
                            "classes"=>'my-2',
                        ],
                        [
                            "name"=>"description",
                            "type"=>"description",
                            "text" => "Description",
                            "value" => null,
                            "classes"=>'border-b my-4',
                        ],
                        [
                            "type"=>"repeater",
                            "name"=>"repeator",
                            "text" => "Features",
                            "classes"=>'border-b my-4',
                            "features"=>[
                                [
                                    [
                                        "type"=>"icon_selector",
                                        "name"=>"feature_icon",
                                        "text" => "Icon",
                                        "value" => null,
                                        "classes"=>'my-2',
                                    ],
                                    [
                                        "type"=>"color_picker",
                                        "text" => "Icon Color",
                                        "name"=>"icon_color",
                                        "value"=>'#000000',
                                        "default"=>"#000000",
                                        "classes"=>' py-2 ',
                                    ],
                                    [
                                        "type"=>"text",
                                        "name"=>"feature_title",
                                        "text" => "Feature Title",
                                        "value" => null,
                                        "classes"=>'my-2',
                                    ],
                                    [
                                        "type"=>"description",
                                        "name"=>"feature_description",
                                        "text" => "Feature Description",
                                        "value" => null,
                                        "classes"=>'my-2',
                                    ],
                                ],
                                [
                                    [
                                        "type"=>"icon_selector",
                                        "name"=>"feature_icon",
                                        "text" => "Icon",
                                        "value" => null,
                                        "classes"=>'my-2',
                                    ],
                                    [
                                        "type"=>"color_picker",
                                        "text" => "Icon Color",
                                        "name"=>"icon_color",
                                        "value"=>'#000000',
                                        "default"=>"#000000",
                                        "classes"=>' py-2 ',
                                    ],
                                    [
                                        "type"=>"text",
                                        "name"=>"feature_title",
                                        "text" => "Feature Title",
                                        "value" => null,
                                        "classes"=>'my-2',
                                    ],
                                    [
                                        "type"=>"description",
                                        "name"=>"feature_description",
                                        "text" => "Feature Description",
                                        "value" => null,
                                        "classes"=>'my-2',
                                    ],
                                ],
                                [
                                    [
                                        "type"=>"icon_selector",
                                        "name"=>"feature_icon",
                                        "text" => "Icon",
                                        "value" => null,
                                        "classes"=>'my-2',
                                    ],
                                    [
                                        "type"=>"color_picker",
                                        "text" => "Icon Color",
                                        "name"=>"icon_color",
                                        "value"=>'#000000',
                                        "default"=>"#000000",
                                        "classes"=>' py-2 ',
                                    ],
                                    [
                                        "type"=>"text",
                                        "name"=>"feature_title",
                                        "text" => "Feature Title",
                                        "value" => null,
                                        "classes"=>'my-2',
                                    ],
                                    [
                                        "type"=>"description",
                                        "name"=>"feature_description",
                                        "text" => "Feature Description",
                                        "value" => null,
                                        "classes"=>'my-2',
                                    ],
                                ]
                            ]
                        ],
                    ]),
                    'style_settings'=>json_encode(
                    [
                        [
                            "type"=>"slider",
                            "text" => "Font Size",
                            "name"=>"font_size",
                            "options" => [
                                "title" => ["text" => "Feature Title", "value" => 20, "default"=>20,"name"=>"feature_title"],
                                "description" => ["text" => "Feature Description", "value" => 14, "default"=>14,"name"=>"feature_description"]
                            ],
                            "classes"=>'border-b my-4',
                        ]
                    ]),
            ],
            [
                'name' => 'Destinations',
                'type' => 'content',
                'identifier' => 'destinations',
                'layout_settings'=>json_encode(
                    [
                        [
                            "type"=>"layout_selection",
                            "text" => "Layout",
                            "name"=>"layout_selector",
                            "options" => [
                                "image" => ["text" => "Image", "value" => null],
                                "video" => ["text" => "Video", "value" => null]
                            ],
                            "value"=>null,
                            "classes"=>'border-b my-4',
                        ],
                        [
                            "type"=>"text",
                            "name"=>"title",
                            "text" => "Title",
                            "value" => null,
                            "classes"=>'my-2',
                        ],
                        [
                            "type"=>"description",
                            "name"=>"description",
                            "text" => "Description",
                            "value" => null,
                            "classes"=>'border-b my-4',
                        ],
                        [
                            "type"=>"select",
                            "name"=>"destination_filter",
                            "text" => "Choose Destinations",
                            "value"=>"custom",
                            "options"=>[
                                "custom"
                            ],
                            "destinations_id"=>null,
                            "classes"=>'border-b my-4',
                        ],
                        [
                            "type"=>"text",
                            "name"=>"destionation_button_label",
                            "text" => "Destination Button Label",
                            "value" => null,
                            "classes"=>' my-2',
                        ],
                        [
                            "type"=>"text",
                            "name"=>"button_label",
                            "text" => "Button Label",
                            "value" => null,
                            "classes"=>' my-2',
                        ],
                        [
                            "type"=>"text",
                            "name"=>"button_url",
                            "text" => "Button URL",
                            "value" => null,
                            "classes"=>'border-b my-4',
                        ],
                    ]
                ),
                'style_settings'=>json_encode(
                    [
                        [
                            "type"=>"selection_option",
                            "text" => "Button Type",
                            "name" => "button_type",
                            "value" => "ghost",
                            "options" => [
                                "filled" => ["text" => "Filled", "value" => null],
                                "ghost" => ["text" => "Ghost", "value" => null],
                            ],
                            "classes"=>'border-b my-4',
                        ],
                    ]
                )
            ],
            [
                'name' => 'Trip Gallery',
                'type' => 'content',
                'identifier' => 'trip_gallery'
            ],
            [
                'name' => 'Activities',
                'type' => 'content',
                'identifier' => 'activities',
                'layout_settings'=>json_encode(
                    [
                        [
                            "type"=>"layout_selection",
                            "text" => "Layout",
                            "name"=>"layout_selector",
                            "options" => [
                                "image" => ["text" => "Image", "value" => null],
                                "video" => ["text" => "Video", "value" => null]
                            ],
                            "value"=>null,
                            "classes"=>'border-b my-4',
                        ],
                        [
                            "type"=>"text",
                            "name"=>"title",
                            "text" => "Title",
                            "value" => null,
                            "classes"=>'my-2',
                        ],
                        [
                            "type"=>"description",
                            "name"=>"description",
                            "text" => "Description",
                            "value" => null,
                            "classes"=>'border-b my-4',
                        ],
                        [
                            "type"=>"select",
                            "name"=>"activity_filter",
                            "text" => "Choose Activity",
                            "value"=>"custom",
                            "options"=>[
                                "custom"
                            ],
                            "activities_id"=>null,
                            "classes"=>'border-b my-4',
                        ],
                        [
                            "type"=>"text",
                            "name"=>"button_label",
                            "text" => "Button Label",
                            "value" => null,
                            "classes"=>' my-2',
                        ],
                        [
                            "type"=>"text",
                            "name"=>"button_url",
                            "text" => "Button URL",
                            "value" => null,
                            "classes"=>'border-b my-4',
                        ],
                    ]
                ),
                'style_settings'=>json_encode(
                    [
                        [
                            "type"=>"selection_option",
                            "text" => "Button Type",
                            "name" => "button_type",
                            "value" => "ghost",
                            "options" => [
                                "filled" => ["text" => "Filled", "value" => null],
                                "ghost" => ["text" => "Ghost", "value" => null],
                            ],
                            "classes"=>'border-b my-4',
                        ],
                    ]
                )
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
