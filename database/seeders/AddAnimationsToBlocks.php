<?php

namespace Database\Seeders;

// Import the Block model (adjust path if needed)
use App\Models\Block;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AddAnimationsToBlocks extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->addAnimationsToHeroBlock();
    }

    private function addAnimationsToHeroBlock() {
        $block = Block::where('identifier', 'hero')
            ->first();

        // Add check if block exists
        if (!$block) {
            $this->command->warn("Block with identifier 'hero' not found.");
            return;
        }

        // Decode as an associative array for easier handling
        $decoded_style_settings = json_decode($block->style_settings, true);

        // Add check for invalid JSON
        if (!is_array($decoded_style_settings)) {
             $this->command->warn("Style settings for block 'hero' are invalid or empty.");
             $decoded_style_settings = []; // Initialize if invalid
        }


        // Use arrays instead of objects for consistency
        $animation = [
            "type" => "select",
            "name" => "animation",
            "text" => "Animation",
            "value" => "fade_in",
            "options" => [
                "fade_in",
                "fade_up",
                "fade_down",
                "fade_left",
                "fade_right",
            ],
            "classes"=>'border-b my-4',
        ];
        $animation_speed = [
            "type" => "selection_option",
            "name" => "animation_speed",
            "text" => "Animation Speed",
            "value" => "slow",
            "options" => [
                "slow" => ["text" => "Slow", "value" => "slow"],
                "medium" => ["text" => "Medium", "value" => "medium"],
                "fast" => ["text" => "Fast", "value" => "fast"],
            ],
            "classes"=>'border-b my-4',
        ];

        // Check if animations exist and update or mark for insertion
        $animation_index = array_search('animation', array_column($decoded_style_settings, 'name'));
        $speed_index = array_search('animation_speed', array_column($decoded_style_settings, 'name'));

        $animation_exists = ($animation_index !== false);
        $speed_exists = ($speed_index !== false);

        if ($animation_exists) {
            $decoded_style_settings[$animation_index] = $animation;
        }

        if ($speed_exists) {
            $decoded_style_settings[$speed_index] = $animation_speed;
        }

        // Prepare elements to insert if they don't already exist
        $elements_to_insert = [];
        if (!$animation_exists) {
            $elements_to_insert[] = $animation;
        }
        if (!$speed_exists) {
            $elements_to_insert[] = $animation_speed;
        }

        // If there are new elements to insert, find 'custom_css' index
        if (!empty($elements_to_insert)) {
            $custom_css_index = array_search('custom_css', array_column($decoded_style_settings, 'name'));

            if ($custom_css_index !== false) {
                // Insert the new elements before 'custom_css'
                array_splice($decoded_style_settings, $custom_css_index, 0, $elements_to_insert);
            } else {
                // If 'custom_css' not found, append the new elements to the end
                $decoded_style_settings = array_merge($decoded_style_settings, $elements_to_insert);
            }
        }

        // Encode the settings back to JSON and save the block
        $block->style_settings = json_encode($decoded_style_settings, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
        $block->save();

        // Add confirmation message
        $this->command->info("Animation settings updated/added for block 'hero'.");
    }
}
