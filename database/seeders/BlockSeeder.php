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
                'identifier' => 'footer',
                'layout_settings'=>json_encode(
                    [
                        [
                            "type"=>"textarea",
                            "text" => "Footer Copyright",
                            "name"=>"footer_copyright",
                            "value"=>'Copyright © 2015-{current_year}',
                            "classes"=>'border-b my-4',
                        ],
                        [
                            "type"=>"switch_toggle",
                            "name"=>"show_payment_gateways",
                            "text" => "Show Payment Gateways",
                            "value" => true,
                            "description" => "Enable this option to show the available payment gateways",
                            "classes"=>'border-b my-4',
                        ],
                    ]
                ),
                'style_settings'=>json_encode(
                    [
                        [
                            "type"=>"color_picker",
                            "text" => "Background Color",
                            "name"=>"background_color",
                            "value"=>"#101F37",
                            "default"=>"#101F37",
                            "classes"=>'py-3',
                        ],
                        [
                            "type"=>"color_picker",
                            "text" => "Text Color",
                            "name"=>"text_color",
                            "value"=>"#FFFFFF",
                            "default"=>"#FFFFFF",
                            "classes"=>'py-3',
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
                            "image" => ["text" => "Image", "value" => null,"opacity"=>'0.8'],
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
                        "type"=>"url",
                        "name"=>"button_url",
                        "text" => "Button URL",
                        "value" => null,
                        "classes"=>'border-b my-4',
                    ],
                    [
                        "type"=>"switch_toggle",
                        "name"=>"show_trip_search",
                        "text" => "Show Tour Search",
                        "value" => true,
                        "description" => "Enable this option to show the tour search",
                        "classes"=>'border-b my-4',
                    ],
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
                            "title" => ["text" => "Title", "value" => 64, "default"=>64,"name"=>"heading"],
                            "description" => ["text" => "Description", "value" => 22, "default"=>22,"name"=>"description"]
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
                            "text" => "No of Tours",
                            "value"=>6,
                            "default"=>6,
                            "classes"=>'my-4',
                        ],
                        [
                            "type"=>"select",
                            "name"=>"trips_filter",
                            "text" => "Tours Filter",
                            "value"=>"based_on_discount",
                            "options"=>[
                                "based_on_discount",
                                "choose_tours"
                            ],
                            "trips_id"=>null,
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
                            "type"=>"url",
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
                            "value"=>"#F2F7FC",
                            "default"=>"#F2F7FC",
                            "classes"=>'py-3',
                        ],
                        [
                            "type"=>"color_picker",
                            "text" => "Discount Batch",
                            "name"=>"discount_batch",
                            "value"=>"#FF754C",
                            "default"=>"#FF754C",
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
                                        "value"=>'#878CFF',
                                        "default"=>"#878CFF",
                                        "classes"=>'py-2',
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
                                        "value"=>'#4CD4AB',
                                        "default"=>"#4CD4AB",
                                        "classes"=>'py-2',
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
                                        "value"=>'#FFAF4E',
                                        "default"=>"#FFAF4E",
                                        "classes"=>'py-2',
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
                                "title" => ["text" => " Title", "value" => 24, "default"=>24,"name"=>"feature_title"],
                                "description" => ["text" => " Description", "value" => 18, "default"=>18,"name"=>"feature_description"]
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
                            "classes"=>'my-2',
                        ],
                        [
                            "type"=>"text",
                            "name"=>"button_label",
                            "text" => "Button Label",
                            "value" => null,
                            "classes"=>'my-2',
                        ],
                        [
                            "type"=>"url",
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
                            "name"=>"custom_css",
                            "type"=>"custom_css",
                            "text" => "Custom CSS",
                            "value" => null,
                            "classes"=>'',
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
                            "classes"=>'my-2',
                        ],
                        [
                            "type"=>"url",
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
                            "name"=>"custom_css",
                            "type"=>"custom_css",
                            "text" => "Custom CSS",
                            "value" => null,
                            "classes"=>'',
                        ],
                    ]
                )
            ],
            [
                'name' => 'Call to action',
                'type' => 'content',
                'identifier' => 'call_to_action',
                'layout_settings'=>json_encode(
                    [
                        [
                            "type"=>"selection_option",
                            "text" => "Banner Image",
                            "name"=>"banner_image",
                            "options" => [
                                "image" => ["text" => "Image", "value" => null]
                            ],
                            "value"=>'image',
                            "classes"=>'border-b my-4',
                        ],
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
                            "type"=>"text",
                            "name"=>"button_label",
                            "text" => "Button Label",
                            "value" => null,
                            "classes"=>'my-2',
                        ],
                        [
                            "type"=>"url",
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
                            "text" => "Text Alignment",
                            "name" => "text_align",
                            "value" => "center",
                            "options" => [
                                "left" => ["text" => "Left", "value" => null],
                                "center" => ["text" => "Center", "value" => null],
                                "right" => ["text" => "Right", "value" => null],
                            ],
                            "classes"=>'border-b my-4',
                        ],
                        [
                            "type"=>"slider",
                            "text" => "Font Size",
                            "name"=>"font_size",
                            "options" => [
                                "title" => ["text" => "Title", "value" => 40, "default"=>40,"name"=>"cta_title"],
                                "description" => ["text" => " Description", "value" => 18, "default"=>18,"name"=>"cta_description"]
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
                )
            ],
            [
                'name' => 'Blog',
                'type' => 'content',
                'identifier' => 'blog'
            ],
            [
                'name' => 'About',
                'type' => 'content',
                'identifier' => 'about',
                'layout_settings'=>json_encode(
                    [
                        [
                            "type"=>"selection_option",
                            "text" => "Primary Image",
                            "name"=>"primary_banner",
                            "options" => [
                                "image" => ["text" => "Image", "value" => null]
                            ],
                            "value"=>'image',
                            "classes"=>'border-b my-4',
                        ],
                        [
                            "type"=>"selection_option",
                            "text" => "Secondary Image",
                            "name"=>"secondary_banner",
                            "options" => [
                                "image" => ["text" => "Image", "value" => null]
                            ],
                            "value"=>'image',
                            "classes"=>'border-b my-4',
                        ],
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
                            "type"=>"text",
                            "name"=>"button_label",
                            "text" => "Button Label",
                            "value" => null,
                            "classes"=>'my-2',
                        ],
                        [
                            "type"=>"url",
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
                            "text" => "Image Alignment",
                            "name" => "image_align",
                            "value" => "left",
                            "options" => [
                                "left" => ["text" => "Left", "value" => null],
                                "right" => ["text" => "Right", "value" => null],
                            ],
                            "classes"=>'border-b my-4',
                        ],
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
                            "type"=>"slider",
                            "text" => "Font Size",
                            "name"=>"font_size",
                            "options" => [
                                "title" => ["text" => " Title", "value" => 40, "default"=>40,"name"=>"about_title"],
                                "description" => ["text" => " Description", "value" => 18, "default"=>18,"name"=>"about_description"]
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
                )
            ],
            [
                'name' => 'Clients & Partners',
                'type' => 'content',
                'identifier' => 'clients_and_partners',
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
                            "type"=>"repeater",
                            "name"=>"repeator",
                            "text" => "Brands",
                            "classes"=>'border-b my-4',
                            "features"=>[
                                [
                                    [
                                        "type"=>"image_picker",
                                        "name"=>"brand_logo",
                                        "text" => "Logo",
                                        "value" => null,
                                        "classes"=>'my-2',
                                    ],
                                    [
                                        "type"=>"text",
                                        "name"=>"brand_name",
                                        "text" => "Brand Name",
                                        "value" => null,
                                        "classes"=>'my-2',
                                    ],
                                    [
                                        "type"=>"text",
                                        "name"=>"brand_link",
                                        "text" => "Brand Link",
                                        "value" => null,
                                        "classes"=>'my-2',
                                    ],
                                ],
                            ]
                        ],
                    ]
                ),
                'style_settings'=>json_encode(
                    [
                        [
                            "type"=>"slider",
                            "text" => "Font Size",
                            "name"=>"font_size",
                            "options" => [
                                "title" => ["text" => "Title", "value" => 40, "default"=>40,"name"=>"about_title"],
                            ],
                            "classes"=>'border-b my-4',
                        ],
                        [
                            "name"=>"custom_css",
                            "type"=>"custom_css",
                            "text" => "Custom CSS",
                            "value" => null,
                            "classes"=>'border-b my-4',
                        ],
                    ]
                )
            ],
        ];

        array_walk($blocks, fn($block) => Block::create($block));
    }
}
