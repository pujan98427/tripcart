<?php

namespace Database\Seeders;

use App\Models\Block;
use Illuminate\Database\Seeder;
use App\Models\BlockLayout;

class CustomerReviewBlockSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $block = [
            'name' => 'Customer Reviews',
            'type' => 'content',
            'identifier' => 'customer_reviews',
            'layout_settings' => json_encode([
                [
                    "type" => "text",
                    "name" => "title",
                    "text" => "Title",
                    "value" => "Trusted by Thousands of Explorers",
                    "classes" => 'my-2',
                ],
                [
                    "type" => "description",
                    "name" => "description",
                    "text" => "Description",
                    "value" => "Hear directly from our travelers - real experiences, honest feedback, and memories that last a lifetime.",
                    "classes" => 'border-b my-4',
                ],
                [
                    "type" => "select",
                    "name"=> "review_platforms",
                    "text"=> "Review Platforms",
                    "value"=> "custom",
                    "options"=>[
                        "custom"
                    ],
                    "platform_id"=> null,
                    "classes"=> 'border-b my-4',
                ],
                [
                    "type"=>"slider",
                    "name"=>"no_of_reviews",
                    "text" => "No. of Reviews",
                    "value"=>6,
                    "default"=>6,
                    "max"=>12,
                    "classes"=>'my-4',
                ],
                [
                    "type"=>"slider",
                    "name"=>"reviews_per_row",
                    "text" => "Reviews per Row",
                    "value"=>3,
                    "default"=>3,
                    "max"=>4,
                    "classes"=>'border-b my-4',
                ],
                [
                    "type"=>"text",
                    "name"=>"button_label",
                    "text" => "Button Label",
                    "value" => "View All Reviews",
                    "classes"=>'my-2',
                ],
                [
                    "type"=>"url",
                    "name"=>"button_url",
                    "text" => "Button URL",
                    "value" => null,
                    "classes"=>'border-b my-4',
                ],
                // Add more layout settings as needed
            ]),
            'style_settings' => json_encode([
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
                    "type" => "color_picker",
                    "text" => "Background Color",
                    "name" => "background_color",
                    "value" => "#FFFFFF",
                    "default" => "#FFFFFF",
                    "classes" => 'border-b my-4',
                ],
                [
                    "type"=>"slider",
                    "text" => "Padding",
                    "name"=>"padding",
                    "options" => [
                        "top" => ["text" => "Top", "value" => 16, "default"=>16,"name"=>"padding"],
                        "right" => ["text" => "Right", "value" => 16, "default"=>16,"name"=>"padding"],
                        "bottom" => ["text" => "Bottom", "value" => 16, "default"=>16,"name"=>"padding"],
                        "left" => ["text" => "Left", "value" => 16, "default"=>16,"name"=>"padding"],
                    ],
                    "classes"=>'border-b my-4',
                ],
                [
                    "type"=>"slider",
                    "text" => "Margin",
                    "name"=>"margin",
                    "options" => [
                        "top" => ["text" => "Top", "value" => 16, "default"=>16,"name"=>"margin"],
                        "bottom" => ["text" => "Bottom", "value" => 16, "default"=>16,"name"=>"margin"],
                    ],
                    "classes"=>'border-b my-4',
                ],
                // Add more style settings as needed
            ]),
            'created_at' => now(),
            'updated_at' => now()
        ];

        // Create the block and get the instance
        $createdBlock = Block::updateOrCreate(['identifier' => $block['identifier']], $block);

        $blockLayout = [
            'name' => 'Customer Reviews Default',
            'block_id' => $createdBlock->id,  // Use the actual block ID
            'identifier' => 'customer_reviews_default',
        ];

        BlockLayout::updateOrCreate(['identifier' => $blockLayout['identifier']], $blockLayout);
    }
}
