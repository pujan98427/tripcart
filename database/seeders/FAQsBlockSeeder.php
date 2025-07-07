<?php

namespace Database\Seeders;

use App\Models\Block;
use Illuminate\Database\Seeder;
use App\Models\BlockLayout;

class FAQsBlockSeeder extends Seeder
{
    private array $animation = [
        "type" => "select",
        "name" => "animation",
        "text" => "Animation",
        "value" => "none",
        "options" => [
            "none",
            "slide_up_fade_in",
            "slide_down_fade_in",
            "slide_left_fade_in",
            "slide_right_fade_in",
            "clip_in",
            "zoom_in",
            "zoom_out",
            "zoom_in_up",
            "zoom_in_down",
            "zoom_in_left",
            "zoom_in_right",
            "zoom_out_up",
            "zoom_out_down",
            "zoom_out_left",
            "zoom_out_right",
            "flip_left",
            "flip_right",
            "flip_up",
            "flip_down",
        ],
        "classes" => 'mt-4',
    ];

    private array $card_animation = [
        "type" => "select",
        "name" => "card_animation",
        "text" => "Card Animation",
        "value" => "none",
        "options" => [
            "none",
            "slide_up_fade_in",
            "slide_down_fade_in",
            "slide_left_fade_in",
            "slide_right_fade_in",
            "clip_in",
            "zoom_in",
            "zoom_out",
            "zoom_in_up",
            "zoom_in_down",
            "zoom_in_left",
            "zoom_in_right",
            "zoom_out_up",
            "zoom_out_down",
            "zoom_out_left",
            "zoom_out_right",
            "flip_left",
            "flip_right",
            "flip_up",
            "flip_down",
        ],
        "classes" => 'mt-4',
    ];
    private array $animation_speed = [
        "type" => "selection_option",
        "name" => "animation_speed",
        "text" => "Animation Speed",
        "value" => "slow",
        "options" => [
            "slow" => ["text" => "Slow", "value" => "slow"],
            "medium" => ["text" => "Medium", "value" => "medium"],
            "fast" => ["text" => "Fast", "value" => "fast"],
        ],
        "classes" => 'mt-4',
    ];

    private array $animation_delay = [
        "type" => "select",
        "name" => "animation_delay",
        "text" => "Animation Delay",
        "value" => "none",
        "options" => [
            "none",
            "100ms",
            "200ms",
            "300ms",
            "400ms",
            "500ms",
        ],
        "classes" => 'mt-4',
    ];
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $block = [
            'name' => 'FAQs Section',
            'type' => 'content',
            'identifier' => 'faqs_section',
            'layout_settings' => json_encode(
                [
                    [
                        'type' => 'text',
                        'name' => 'title',
                        'text' => 'Title',
                        'value' => 'All Your Questions, Answered',
                        'classes' => 'my-2',
                    ],
                    [
                        'type' => 'description',
                        'name' => 'description',
                        'text' => 'Description',
                        'value' => 'Everything you need to know before getting started.',
                        'classes' => 'border-b my-4',
                    ],
                    [
                        'type' => 'repeater',
                        'name' => 'repeator',
                        'text' => 'FAQs',
                        'classes' => 'border-b my-4',
                        'features' => [
                            [
                                [
                                    'type' => 'text',
                                    'name' => 'question',
                                    'text' => 'Question',
                                    'value' => 'What is Tripcart and who is it for?',
                                    'classes' => 'my-2',
                                ],
                                [
                                    'type' => 'editor_js',
                                    'name' => 'editor_js_0',
                                    'tools' => ['nestedList', 'header', 'underline'], // Specify allowed EditorJS tools (list, header, paragraph, delimiter, etc.) or pass null to enable all available tools
                                    'reusable_block' => false,
                                    'text' => 'Answer',
                                    'value' => [
                                        'time' => time() * 1000,
                                        'blocks' => [
                                            [
                                                'type' => 'paragraph',
                                                'data' => [
                                                    'text' => 'Tripcart is a powerful platform built for tour operators, travel agencies, and developers to create SEO-optimized, customizable booking websites with ease.'
                                                ]
                                            ]
                                        ]
                                    ],
                                    'classes' => 'my-2',
                                ],
                            ],
                            [
                                [
                                    'type' => 'text',
                                    'name' => 'question',
                                    'text' => 'Question',
                                    'value' => 'Do I need coding skills to use Tripcart?',
                                    'classes' => 'my-2',
                                ],
                                [
                                    'type' => 'editor_js',
                                    'name' => 'editor_js_1',
                                    'tools' => ['nestedList', 'header', 'underline'], // Specify allowed EditorJS tools (list, header, paragraph, delimiter, etc.) or pass null to enable all available tools
                                    'reusable_block' => false,
                                    'text' => 'Answer',
                                    'value' => [
                                        'time' => time() * 1000,
                                        'blocks' => [
                                            [
                                                'type' => 'paragraph',
                                                'data' => [
                                                    'text' => "No, you don't need any coding knowledge to use Tripcart. It's a no-code platform with simple, user-friendly tools."
                                                ]
                                            ]
                                        ]
                                    ],
                                    'classes' => 'my-2',
                                ],
                            ]
                        ]
                    ]
                ]
            ),
            'style_settings' => json_encode(
                [
                    [
                        "type" => "slider",
                        "text" => "Font Size",
                        "name" => "font_size",
                        "options" => [
                            "title" => ["text" => "Question", "value" => 20, "default" => 20, "name" => "feature_title"],
                            "description" => ["text" => "Answer", "value" => 18, "default" => 18, "name" => "feature_description"]
                        ],
                        "classes" => 'border-b my-4',
                    ],
                    $this->animation,
                    $this->animation_speed,
                    $this->animation_delay,
                    $this->card_animation,
                    [
                        "name"=>"custom_css",
                        "type"=>"custom_css",
                        "text" => "Custom CSS",
                        "value" => null,
                        "classes"=>'',
                    ],
                ]
            ),
            'created_at' => now(),
            'updated_at' => now()
        ];

        $createdBlock = Block::updateOrCreate(['identifier' => $block['identifier']], $block);

        $blockLayout = [
            'name' => 'FAQs Section Default',
            'block_id' => $createdBlock->id,
            'identifier' => 'faqs_section_default',
        ];

        BlockLayout::updateOrCreate(['identifier' => $blockLayout['identifier']], $blockLayout);
    }
}
