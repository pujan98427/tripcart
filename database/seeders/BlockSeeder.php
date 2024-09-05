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
                'identifier' => 'header',
                'layout_settings'=>json_encode(
                    [
                        [
                            "type"=>"selection_option",
                            "text" => "Site Logo",
                            "name"=>"site_logo",
                            "options" => [
                                "image" => ["text" => "Image", "value" => null, "allow_opacity"=>false,"show_tooltip"=>true, "tooltip"=>"Recommended image size: 512px x 512px"],
                            ],
                            "value"=>'image',
                            "classes"=>'my-4',
                        ],
                        [
                            "type"=>"slider",
                            "name"=>"image_width",
                            "text" => "Logo Width",
                            "value"=>120,
                            "default"=>120,
                            "max"=>300,
                            "classes"=>'border-b my-4',
                        ],
                        [
                            "type"=>"text",
                            "name"=>"site_title",
                            "text" => "Site Title",
                            "value" => null,
                            "classes"=>'border-b my-4',
                        ],
                        [
                            "type"=>"text",
                            "name"=>"site_tagline",
                            "text" => "Site Tagline",
                            "value" => null,
                            "classes"=>'border-b my-4',
                        ],
                        [
                            "type"=>"switch_toggle",
                            "name"=>"show_site_title",
                            "text" => "Show Site Title",
                            "value" => true,
                            "description" => "Enable this option to show the site title",
                            "classes"=>'border-b my-4',
                        ],
                        [
                            "type"=>"switch_toggle",
                            "name"=>"show_site_tagline",
                            "text" => "Show Site Tagline",
                            "value" => false,
                            "description" => "Enable this option to show the site tagline",
                            "classes"=>'border-b my-4',
                        ],
                        [
                            "type"=>"selection_option",
                            "text" => "Site Favicon",
                            "name"=>"site_favicon",
                            "options" => [
                                "image" => ["text" => "Image", "value" => null, "allow_opacity"=>false,"show_tooltip"=>true, "tooltip"=>"Recommended image size: 16px x 16px or 32px x 32px"]
                            ],
                            "value"=>'image',
                            "classes"=>'border-b my-4',
                        ],
                        [
                            "type"=>"select",
                            "name"=>"Navigation Menu",
                            "text" => "Choose Navigation Menu",
                            "value"=>"custom",
                            "options"=>[
                                "custom"
                            ],
                            "menu_id"=>null,
                            "classes"=>'border-b my-4',
                        ],
                        [
                            "type"=>"switch_toggle",
                            "name"=>"sticky_menu",
                            "text" => "Sticky Menu",
                            "value" => false,
                            "description" => "Enable this option to make menu bar sticky",
                            "classes"=>'border-b my-4',
                        ],
                        [
                            "type"=>"field_group",
                            "text" => "Contact Information",
                            "name"=>"contact_information",
                            "fields" => [
                                [
                                    "type"=>"text",
                                    "name"=>"site_email",
                                    "text" => "Email",
                                    "value" => null,
                                    "classes"=>'my-2',
                                ],
                                [
                                    "type"=>"text",
                                    "name"=>"site_phone",
                                    "text" => "Phone Number",
                                    "value" => null,
                                    "classes"=>'my-2',
                                ],
                            ],
                            "classes"=>'border-b my-4',
                        ],
                        [
                            "type"=>"social_network",
                            "text" => "Social Network",
                            "name"=>"header_social_network",
                            "options" => [
                                'facebook',
                                'twitter(X)',
                                'instagram',
                                'linkedin',
                                'youtube',
                                'tripadvisor',
                                'trustpilot',
                            ],
                            "value"=>[],
                            "url" => [
                                'facebook'=>[
                                    "type"=>"url",
                                    "name"=>"facebook_url",
                                    "text" => "Facebook",
                                    "value" => null,
                                    "classes"=>'my-2',
                                ],
                                'twitter(X)'=>[
                                    "type"=>"url",
                                    "name"=>"x_url",
                                    "text" => "Twitter(X)",
                                    "value" => null,
                                    "classes"=>'my-2',
                                ],
                                'instagram'=>[
                                    "type"=>"url",
                                    "name"=>"instagram_url",
                                    "text" => "Instagram",
                                    "value" => null,
                                    "classes"=>'my-2',
                                ],
                                'linkedin'=>[
                                    "type"=>"url",
                                    "name"=>"linkedin_url",
                                    "text" => "LinkedIn",
                                    "value" => null,
                                    "classes"=>'my-2',
                                ],
                                'youtube'=>[
                                    "type"=>"url",
                                    "name"=>"youtube_url",
                                    "text" => "Youtube",
                                    "value" => null,
                                    "classes"=>'my-2',
                                ],
                                'tripadvisor'=>[
                                    "type"=>"url",
                                    "name"=>"tripadvisor_url",
                                    "text" => "Tripadvisor",
                                    "value" => null,
                                    "classes"=>'my-2',
                                ],
                                'trustpilot'=>[
                                    "type"=>"url",
                                    "name"=>"trustpilot_url",
                                    "text" => "Trustpilot",
                                    "value" => null,
                                    "classes"=>'my-2',
                                ],
                            ],
                            "classes"=>'border-b my-4',
                        ],
                        [
                            "type"=>"field_group",
                            "text" => "Header Button",
                            "name"=>"header_button",
                            "fields" => [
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
                            ],
                            "classes"=>'border-b my-4',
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
                                "site_title_font" => ["text" => " Title ", "value" => 26, "default"=>26,"name"=>"site_title"],
                                "site_tagline_font" => ["text" => " Tagline ", "value" => 14, "default"=>14,"name"=>"site_tagline"],
                                "navigation_menu_font" => ["text" => " Navigation Menu ", "value" => 16, "default"=>16,"name"=>"site_tagline"]
                            ],
                            "classes"=>'border-b my-4',
                        ],
                        [
                            "type"=>"color_picker",
                            "text" => "Site Title",
                            "name"=>"site_title",
                            "value"=>"#111322",
                            "default"=>"#111322",
                            "classes"=>'border-b my-4',
                        ],
                        [
                            "type"=>"color_picker",
                            "text" => "Site Tagline",
                            "name"=>"site_tagline",
                            "value"=>"#111322",
                            "default"=>"#111322",
                            "classes"=>'border-b my-4',
                        ],
                        [
                            "type"=>"color_picker",
                            "text" => "Navigation Menu",
                            "name"=>"navigation_menu",
                            "value"=>"#111322",
                            "default"=>"#111322",
                            "classes"=>'border-b my-4',
                        ],
                        [
                            "type"=>"color_picker",
                            "text" => "Top Bar Background",
                            "name"=>"top_bar_background",
                            "value"=>"#30374F",
                            "default"=>"#30374F",
                            "classes"=>'border-b my-4',
                        ],
                        [
                            "type"=>"color_picker",
                            "text" => "Top Bar Text",
                            "name"=>"top_bar_text",
                            "value"=>"#FFFFFF",
                            "default"=>"#FFFFFF",
                            "classes"=>'border-b my-4',
                        ],
                        [
                            "type"=>"color_picker",
                            "text" => "Contact Icon",
                            "name"=>"contact_icon",
                            "value"=>"#2A85FF",
                            "default"=>"#2A85FF",
                            "classes"=>'border-b my-4',
                        ],
                        [
                            "type"=>"color_picker",
                            "text" => "Social Icon",
                            "name"=>"social_icon",
                            "value"=>"#D9D9D9",
                            "default"=>"#D9D9D9",
                            "classes"=>'border-b my-4',
                        ],
                        [
                            "type"=>"color_picker",
                            "text" => "Main Bar Background",
                            "name"=>"main_bar_background",
                            "value"=>"#FFFFFF",
                            "default"=>"#FFFFFF",
                            "classes"=>'border-b my-4',
                        ],
                        [
                            "type"=>"color_picker",
                            "text" => "Main Bar Text",
                            "name"=>"main_bar_text",
                            "value"=>"#111322",
                            "default"=>"#111322",
                            "classes"=>'border-b my-4',
                        ],
                        [
                            "type"=>"color_picker",
                            "text" => "Button Background",
                            "name"=>"button_background",
                            "value"=>"#2A85FF",
                            "default"=>"#2A85FF",
                            "classes"=>'border-b my-4',
                        ],
                        [
                            "type"=>"color_picker",
                            "text" => "Button Text",
                            "name"=>"button_text",
                            "value"=>"#FFFFFF",
                            "default"=>"#FFFFFF",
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

            [
                'name' => 'Bottom Footer',
                'type' => 'footer',
                'identifier' => 'footer',
                'layout_settings'=>json_encode(
                    [
                        [
                            "type"=>"description",
                            "text" => "Footer Copyright",
                            "name"=>"footer_copyright",
                            "value"=>'Copyright © {current_year}. All rights reserved.',
                            "classes"=>'border-b my-4',
                            "show_tooltip"=>true,
                            "tooltip"=>"Use {current_year} to automatically display the current year",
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
                            "value"=>"#101011",
                            "default"=>"#101011",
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
                            "image" => ["text" => "Image", "value" => null,"opacity"=>'64',"allow_opacity"=>true,"show_tooltip"=>true, "tooltip"=>"Recommended image size: 1920px x 986px"],
                            "video" => ["text" => "Video", "value" => null]
                        ],
                        "value"=>'image',       //url or image based on condition above
                        "classes"=>'border-b my-4',
                    ],
                    [
                        "type"=>"text",
                        "name"=>"heading",
                        "text" => "Title",
                        "value" => "Discover Your Next Adventure",
                        "classes"=>'my-2',
                    ],
                    [
                        "name"=>"description",
                        "type"=>"description",
                        "text" => "Description",
                        "value" => "You can change this section from Website Settings > Website Builder > Hero.",
                        "classes"=>'border-b my-4',
                    ],
                    [
                        "type"=>"text",
                        "name"=>"button_label",
                        "text" => "Button Label",
                        "value" => "Explore Now",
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
                        "description" => "Enable this feature to show the tour search",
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
                            "value" => "Our Best Selling Tours",
                            "classes"=>'my-2',
                        ],
                        [
                            "type"=>"description",
                            "name"=>"description",
                            "text" => "Description",
                            "value" => "You can change this section from Website Settings > Website Builder > Tour Packages.",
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
                            "value"=>"latest_tours",
                            "options"=>[
                                "latest_tours",
                                "tours_on_discount",
                                "choose_tours"
                            ],
                            "trips_id"=>null,
                            "classes"=>'border-b my-4',
                        ],
                        [
                            "type"=>"text",
                            "name"=>"button_label",
                            "text" => "Button Label",
                            "value" => "View All Tours",
                            "classes"=>'my-2',
                        ],
                        [
                            "type"=>"url",
                            "name"=>"button_url",
                            "text" => "Button URL",
                            "value" => "/tours/ ",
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
                            "value" => "Why Choose Us?",
                            "classes"=>'my-2',
                        ],
                        [
                            "name"=>"description",
                            "type"=>"description",
                            "text" => "Description",
                            "value" => "You can change this section from Website Settings > Website Builder > Feature Section.",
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
                                        "value" => 'plane-up',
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
                                        "value" => "Best Price Guarantee",
                                        "classes"=>'my-2',
                                    ],
                                    [
                                        "type"=>"description",
                                        "name"=>"feature_description",
                                        "text" => "Feature Description",
                                        "value" => "Discover diverse destinations tailored to your interests through our user-friendly platform.",
                                        "classes"=>'my-2',
                                    ],
                                ],
                                [
                                    [
                                        "type"=>"icon_selector",
                                        "name"=>"feature_icon",
                                        "text" => "Icon",
                                        "value" => 'plane-up',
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
                                        "value" => "Best Price Guarantee",
                                        "classes"=>'my-2',
                                    ],
                                    [
                                        "type"=>"description",
                                        "name"=>"feature_description",
                                        "text" => "Feature Description",
                                        "value" => "Discover diverse destinations tailored to your interests through our user-friendly platform.",
                                        "classes"=>'my-2',
                                    ],
                                ],
                                [
                                    [
                                        "type"=>"icon_selector",
                                        "name"=>"feature_icon",
                                        "text" => "Icon",
                                        "value" => 'plane-up',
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
                                        "value" => "Best Price Guarantee",
                                        "classes"=>'my-2',
                                    ],
                                    [
                                        "type"=>"description",
                                        "name"=>"feature_description",
                                        "text" => "Feature Description",
                                        "value" => "Discover diverse destinations tailored to your interests through our user-friendly platform.",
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
                            "value" => "Choose Your Destination",
                            "classes"=>'my-2',
                        ],
                        [
                            "type"=>"description",
                            "name"=>"description",
                            "text" => "Description",
                            "value" => "You can change this section from Website Settings > Website Builder > Destinations.",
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
                            "value" => "Explore All Tours",
                            "classes"=>'my-2',
                        ],
                        [
                            "type"=>"text",
                            "name"=>"button_label",
                            "text" => "Button Label",
                            "value" => "View All Destinations",
                            "classes"=>'my-2',
                        ],
                        [
                            "type"=>"url",
                            "name"=>"button_url",
                            "text" => "Button URL",
                            "value" => "/destinations/ ",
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
                            "value" => "Most Popular Activities",
                            "classes"=>'my-2',
                        ],
                        [
                            "type"=>"description",
                            "name"=>"description",
                            "text" => "Description",
                            "value" => "You can change this section from Website Settings > Website Builder > Activities.",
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
                            "value" => "View All Activities",
                            "classes"=>'my-2',
                        ],
                        [
                            "type"=>"url",
                            "name"=>"button_url",
                            "text" => "Button URL",
                            "value" => "/activities/ ",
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
                'name' => 'Call to Action',
                'type' => 'content',
                'identifier' => 'call_to_action',
                'layout_settings'=>json_encode(
                    [
                        [
                            "type"=>"selection_option",
                            "text" => "Banner Image",
                            "name"=>"banner_image",
                            "options" => [
                                "image" => ["text" => "Image", "value" => null, "opacity"=>'64',"allow_opacity"=>true,"show_tooltip"=>true, "tooltip"=>"Recommended image size:  1400px x 562px"],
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
                            "value" => "Use this Call to Action Section to Promote Tour or Drive Traffic to Important Page.",
                            "classes"=>'my-2',
                        ],
                        [
                            "type"=>"description",
                            "name"=>"description",
                            "text" => "Description",
                            "value" => "You can change this section from Website Settings > Website Builder > Call to Action.",
                            "classes"=>'border-b my-4',
                        ],
                        [
                            "type"=>"text",
                            "name"=>"button_label",
                            "text" => "Button Label",
                            "value" => "Plan Your Trip",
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
                'identifier' => 'blog',
                'layout_settings'=>json_encode(
                    [
                        [
                            "type"=>"text",
                            "name"=>"title",
                            "text" => "Title",
                            "value" => "Recent Articles",
                            "classes"=>'my-2',
                        ],
                        [
                            "type"=>"description",
                            "name"=>"description",
                            "text" => "Description",
                            "value" => "You can change this section from Website Settings > Website Builder > Blog.",
                            "classes"=>'border-b my-4',
                        ],
                        [
                            "type"=>"select",
                            "name"=>"posts_filter",
                            "text" => "Posts Filter",
                            "value"=>"latest_posts",
                            "options"=>[
                                "latest_posts",
                                "choose_posts"
                            ],
                            "posts_id"=>null,
                            "classes"=>'border-b my-4',
                        ],
                        [
                            "type"=>"text",
                            "name"=>"read_more_label",
                            "text" => "Read More Label",
                            "value" => "Read More",
                            "classes"=>'my-2',
                        ],
                        [
                            "type"=>"text",
                            "name"=>"button_label",
                            "text" => "Button Label",
                            "value" => "View All Articles",
                            "classes"=>'my-2',
                        ],
                        [
                            "type"=>"url",
                            "name"=>"button_url",
                            "text" => "Button URL",
                            "value" => "/blogs/ ",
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
                                "image" => ["text" => "Image", "value" => null,"show_tooltip"=>true, "tooltip"=>"Recommended image size:  572px x 672px"]
                            ],
                            "value"=>'image',
                            "classes"=>'border-b my-4',
                        ],
                        [
                            "type"=>"selection_option",
                            "text" => "Secondary Image",
                            "name"=>"secondary_banner",
                            "options" => [
                                "image" => ["text" => "Image", "value" => null,"show_tooltip"=>true, "tooltip"=>"This image only works on layout 2 and Recommended image size:  256px x 354px"]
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
                            "value" => "About Us",
                            "classes"=>'my-2',
                        ],
                        [
                            "type"=>"description",
                            "name"=>"description",
                            "text" => "Description",
                            "value" => "You can change this section from Website Settings > Website Builder > About. Tell a story about your company here. Use this section to build trust by sharing your company background and expertise. It will humanize your business and differentiate it from competitors. It also provides essential information and boosts your customer engagement.",
                            "classes"=>'border-b my-4',
                        ],
                        [
                            "type"=>"text",
                            "name"=>"button_label",
                            "text" => "Button Label",
                            "value" => "Learn More",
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
                'name' => 'Partners and Associations',
                'type' => 'content',
                'identifier' => 'clients_and_partners',
                'layout_settings'=>json_encode(
                    [
                        [
                            "type"=>"text",
                            "name"=>"title",
                            "text" => "Title",
                            "value" => "Associated with:",
                            "classes"=>'border-b my-4',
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
                                        "value" => ['path'=>asset('images/blocks/clientandpartner/0.svg')],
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
                                [
                                    [
                                        "type"=>"image_picker",
                                        "name"=>"brand_logo",
                                        "text" => "Logo",
                                        "value" => ['path'=>asset('images/blocks/clientandpartner/1.svg')],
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
                                [
                                    [
                                        "type"=>"image_picker",
                                        "name"=>"brand_logo",
                                        "text" => "Logo",
                                        "value" => ['path'=>asset('images/blocks/clientandpartner/2.svg')],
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
                                [
                                    [
                                        "type"=>"image_picker",
                                        "name"=>"brand_logo",
                                        "text" => "Logo",
                                        "value" => ['path'=>asset('images/blocks/clientandpartner/3.svg')],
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
                                [
                                    [
                                        "type"=>"image_picker",
                                        "name"=>"brand_logo",
                                        "text" => "Logo",
                                        "value" => ['path'=>asset('images/blocks/clientandpartner/4.svg')],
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
                                "title" => ["text" => "Title", "value" => 16, "default"=>16,"name"=>"about_title"],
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
            [
                'name' => 'Top Footer',
                'type' => 'footer',
                'identifier' => 'top_footer',
                'layout_settings'=>json_encode(
                    [
                        [
                            "type"=>"switch_toggle",
                            "name"=>"show_image",
                            "text" => "Show Image",
                            "value" => true,
                            "description" => "Enable this option to show image at Footer section",
                            "classes"=>'my-2',
                        ],
                        [
                            "type"=>"selection_option",
                            "text" => "Footer Image",
                            "name"=>"footer_image",
                            "options" => [
                                "image" => ["text" => "Image", "value" => null, "allow_opacity"=>false,"show_tooltip"=>true, "tooltip"=>"Recommended image size:  1920px x 470px"],
                            ],
                            "value"=>'image',
                            "classes"=>'my-2',
                        ],
                    ]
                ),
                'style_settings'=>json_encode(
                    [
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
                'name' => 'Mid Footer',
                'type' => 'footer',
                'identifier' => 'mid_footer',
                'layout_settings'=>json_encode(
                    [
                        [
                            "type"=>"switch_toggle",
                            "name"=>"show_logo",
                            "text" => "Show Logo",
                            "value" => true,
                            "description" => "Enable this option to show logo at Footer section",
                            "classes"=>'my-2',
                        ],
                        [
                            "type"=>"selection_option",
                            "text" => "Footer Logo",
                            "name"=>"footer_logo",
                            "options" => [
                                "image" => ["text" => "Image", "value" => null, "allow_opacity"=>false,"show_tooltip"=>true, "tooltip"=>"Recommended image size:  512px x 512px"],
                            ],
                            "value"=>'image',
                            "classes"=>'my-2',
                        ],
                        [
                            "type"=>"slider",
                            "name"=>"image_width",
                            "text" => "Image Width",
                            "value"=>120,
                            "default"=>120,
                            "max"=>300,
                            "classes"=>'border-b my-4',
                        ],
                        [
                            "name"=>"description",
                            "type"=>"description",
                            "text" => "Short Description",
                            "value" => null,
                            "classes"=>'border-b my-4',
                        ],
                        [
                            "type"=>"repeater",
                            "name"=>"repeator",
                            "text" => "Contact Info",
                            "classes"=>'border-b my-4',
                            "features"=>[
                                [
                                    [
                                        "type"=>"icon_selector",
                                        "name"=>"contact_icon",
                                        "text" => "Icon",
                                        "value" => "phone-volume",
                                        "classes"=>'my-2',
                                    ],
                                    [
                                        "type"=>"text",
                                        "name"=>"footer_content",
                                        "text" => "Content",
                                        "value" => "(+12) 123 456 7890",
                                        "classes"=>'my-2',
                                    ],
                                    [
                                        "type"=>"text",
                                        "name"=>"footer_link",
                                        "text" => "Link",
                                        "value" => "tel:(+12) 123 456 7890",
                                        "classes"=>'my-2',
                                    ],
                                ],
                                [
                                    [
                                        "type"=>"icon_selector",
                                        "name"=>"feature_icon",
                                        "text" => "Icon",
                                        "value" => "envelope",
                                        "classes"=>'my-2',
                                    ],
                                    [
                                        "type"=>"text",
                                        "name"=>"footer_content",
                                        "text" => "Content",
                                        "value" => "email@company.com",
                                        "classes"=>'my-2',
                                    ],
                                    [
                                        "type"=>"text",
                                        "name"=>"footer_link",
                                        "text" => "Link",
                                        "value" => "mailto:email@company.com",
                                        "classes"=>'my-2',
                                    ],
                                ],
                                [
                                    [
                                        "type"=>"icon_selector",
                                        "name"=>"feature_icon",
                                        "text" => "Icon",
                                        "value" => "location-dot",
                                        "classes"=>'my-2',
                                    ],
                                    [
                                        "type"=>"text",
                                        "name"=>"footer_content",
                                        "text" => "Content",
                                        "value" => "10960,Dylan Loren, Orlando, FL",
                                        "classes"=>'my-2',
                                    ],
                                    [
                                        "type"=>"text",
                                        "name"=>"footer_link",
                                        "text" => "Link",
                                        "value" => null,
                                        "classes"=>'my-2',
                                    ],
                                ],
                            ]
                        ],
                        [
                            "type"=>"select",
                            "name"=>"column_two_menu",
                            "text" => "Column Two Menu",
                            "value"=>"custom",
                            "options"=>[
                                "custom"
                            ],
                            "menu_id"=>null,
                            "classes"=>'border-b my-4',
                        ],
                        [
                            "type"=>"select",
                            "name"=>"column_three_menu",
                            "text" => "Column Three Menu",
                            "value"=>"custom",
                            "options"=>[
                                "custom"
                            ],
                            "menu_id"=>null,
                            "classes"=>'border-b my-4',
                        ],
                        [
                            "type"=>"select",
                            "name"=>"column_four_menu",
                            "text" => "Column Four Menu",
                            "value"=>"custom",
                            "options"=>[
                                "custom"
                            ],
                            "menu_id"=>null,
                            "classes"=>'border-b my-4',
                        ],
                        [
                            "type"=>"select",
                            "name"=>"column_five_menu",
                            "text" => "Column Five Menu",
                            "value"=>"custom",
                            "options"=>[
                                "custom"
                            ],
                            "menu_id"=>null,
                            "classes"=>'border-b my-4',
                        ],
                        [
                            "type"=>"field_group",
                            "text" => "Social Media Settings",
                            "name"=>"social_media_settings",
                            "fields" => [
                                [
                                    "type"=>"switch_toggle",
                                    "name"=>"show_social_media_icons",
                                    "text" => "Display Social Media",
                                    "value" => true,
                                    "description" => "This shows the social networks set in the header section.",
                                    "classes"=>'my-2',
                                ],
                                [
                                    "type"=>"text",
                                    "name"=>"social_media_label",
                                    "text" => "Label",
                                    "value" => "Follow Us",
                                    "classes"=>'my-2',
                                ],
                            ],
                            "classes"=>'border-b my-4',
                        ],
                        [
                            "type"=>"field_group",
                            "text" => "Affiliated With",
                            "name"=>"affiliated_with",
                            "fields" => [
                                [
                                    "type"=>"text",
                                    "name"=>"affiliated_with_label",
                                    "text" => "Label",
                                    "value" => "Affiliated With",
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
                                                "text" => "Affiliation Logo",
                                                "value" => ['path'=>asset('images/static/dummyLogo.png')],
                                                "classes"=>'my-2',
                                            ],
                                            [
                                                "type"=>"text",
                                                "name"=>"brand_name",
                                                "text" => "Brand Name",
                                                "value" => "Logo",
                                                "classes"=>'my-2',
                                            ],
                                            [
                                                "type"=>"text",
                                                "name"=>"brand_link",
                                                "text" => "Brand Link",
                                                "value" => "#",
                                                "classes"=>'my-2',
                                            ],
                                        ],
                                    ]
                                ],
                            ],
                            "classes"=>'border-b my-4',
                        ],
                        [
                            "type"=>"field_group",
                            "text" => "Recommended On",
                            "name"=>"recommended_on",
                            "fields" => [
                                [
                                    "type"=>"text",
                                    "name"=>"recommended_on_label",
                                    "text" => "Label",
                                    "value" => "Recommended On",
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
                                                "text" => "Recommendation Logo",
                                                "value" => ['path'=>asset('images/static/dummyImage.png')],
                                                "classes"=>'my-2',
                                            ],
                                            [
                                                "type"=>"text",
                                                "name"=>"brand_name",
                                                "text" => "Brand Name",
                                                "value" => 'Logo',
                                                "classes"=>'my-2',
                                            ],
                                            [
                                                "type"=>"text",
                                                "name"=>"brand_link",
                                                "text" => "Brand Link",
                                                "value" => '#',
                                                "classes"=>'my-2',
                                            ],
                                        ],
                                    ]
                                ],
                            ],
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
                            "value"=>"#101011",
                            "default"=>"#101011",
                            "classes"=>'py-3',
                        ],
                        [
                            "type"=>"color_picker",
                            "text" => "Text Color",
                            "name"=>"text_color",
                            "value"=>"#FFFFFF",
                            "default"=>"#FFFFFF",
                            "classes"=>'border-b my-4',
                        ],
                        [
                            "type"=>"slider",
                            "text" => "Font Size",
                            "name"=>"font_size",
                            "options" => [
                                "menu" => ["text" => "Menu", "value" => 16, "default"=>16,"name"=>"menu_size"],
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
    }
}
