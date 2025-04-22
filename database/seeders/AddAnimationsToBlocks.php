<?php

namespace Database\Seeders;

// Import the Block model (adjust path if needed)
use App\Models\Block;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\UserPageBlock;
use Illuminate\Support\Facades\Log;


class AddAnimationsToBlocks extends Seeder
{
    // Add these as private properties at the class level
    private array $animation = [
        "type" => "select",
        "name" => "animation",
        "text" => "Animation",
        "value" => "none",
        "options" => [
            "none",
            "fade_in",
            "fade_up",
            "fade_down",
            "fade_left",
            "fade_right",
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
        "classes" => 'border-b my-4',
    ];

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Call the reusable function for each block identifier
        $this->updateBlockAnimationSettings('hero');
        $this->updateBlockAnimationSettings('feature_section');
        $this->updateBlockAnimationSettings('tour_packages');
        $this->updateBlockAnimationSettings('destinations');
        
        // Add call to new function with specific block layout IDs
        $this->updateUserPageBlocksSettings([1]); // user page block id for hero
        $this->updateUserPageBlocksSettings([5]); // user page block id for feature section
        $this->updateUserPageBlocksSettings([4, 20, 21, 22]); // user page block ids for tour packages
        $this->updateUserPageBlocksSettings([6, 18, 19]); // user page block ids for destinations
    }

    /**
     * Updates the style_settings of a block with animation options.
     *
     * @param string|null $blockIdentifier The identifier of the block to update.
     * @return void
     * @throws \InvalidArgumentException If identifier is not provided
     */
    private function updateBlockAnimationSettings(string $blockIdentifier): void
    {
        if (!$blockIdentifier) {
            throw new \InvalidArgumentException('Block identifier must be provided.');
        }

        $block = Block::where('identifier', $blockIdentifier)->first();


        // Add check if block exists
        if (!$block) {
            $identifier = $blockIdentifier ? "identifier '{$blockIdentifier}'" : '';
            $this->command->warn("Block with " . trim("{$identifier}") . " not found.");
            return;
        }

        // Decode as an associative array for easier handling
        $decoded_style_settings = json_decode($block->style_settings, true);

        // Add check for invalid JSON
        if (!is_array($decoded_style_settings)) {
            $this->command->warn("Style settings for block '{$blockIdentifier}' are invalid or empty.");
            $decoded_style_settings = []; // Initialize if invalid
        }


        // Check if animations exist and update or mark for insertion
        $animation_index = array_search('animation', array_column($decoded_style_settings, 'name'));
        $speed_index = array_search('animation_speed', array_column($decoded_style_settings, 'name'));
        $animation_delay_index = array_search('animation_delay', array_column($decoded_style_settings, 'name'));

        $animation_exists = ($animation_index !== false);
        $speed_exists = ($speed_index !== false);
        $animation_delay_exists = ($animation_delay_index !== false);

        if ($animation_exists) {
            $decoded_style_settings[$animation_index] = $this->animation;
        }

        if ($speed_exists) {
            $decoded_style_settings[$speed_index] = $this->animation_speed;
        }

        if ($animation_delay_exists) {
            $decoded_style_settings[$animation_delay_index] = $this->animation_delay;
        }

        // Prepare elements to insert if they don't already exist
        $elements_to_insert = [];
        if (!$animation_exists) {
            $elements_to_insert[] = $this->animation;
        }
        if (!$speed_exists) {
            $elements_to_insert[] = $this->animation_speed;
        }
        if (!$animation_delay_exists) {
            $elements_to_insert[] = $this->animation_delay;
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
        $this->command->info("Animation settings updated/added for block '{$blockIdentifier}'.");
    }

    /**
     * Updates the animation settings for existing UserPageBlocks
     *
     * @param array $blockLayoutIds Array of block layout IDs to update
     * @return void
     */
    private function updateUserPageBlocksSettings(array $blockLayoutIds): void
    {
        if (empty($blockLayoutIds)) {
            $this->command->warn("No block layout IDs provided.");
            return;
        }

        $user_page_blocks = UserPageBlock::whereIn('block_layout_id', $blockLayoutIds)->get();
        
        if ($user_page_blocks->isEmpty()) {
            $this->command->warn("No user page blocks found for the provided layout IDs: " . implode(', ', $blockLayoutIds));
            return;
        }

        foreach ($user_page_blocks as $user_page_block) {
            $settings = json_decode($user_page_block->settings, true);
            
            // Check if settings is valid JSON and has style_settings
            if (!is_array($settings) || !isset($settings['1']) || !isset($settings['1']['style_settings'])) {
                $this->command->warn("Invalid settings for UserPageBlock ID: {$user_page_block->id}");
                continue;
            }

            $style_settings = $settings['1']['style_settings'];

            // Check if animations exist and update or mark for insertion
            $animation_index = array_search('animation', array_column($style_settings, 'name'));
            $speed_index = array_search('animation_speed', array_column($style_settings, 'name'));
            $animation_delay_index = array_search('animation_delay', array_column($style_settings, 'name'));

            $animation_exists = ($animation_index !== false);
            $speed_exists = ($speed_index !== false);
            $animation_delay_exists = ($animation_delay_index !== false);

            if ($animation_exists) {
                $style_settings[$animation_index] = $this->animation;
            }

            if ($speed_exists) {
                $style_settings[$speed_index] = $this->animation_speed;
            }

            if ($animation_delay_exists) {
                $style_settings[$animation_delay_index] = $this->animation_delay;
            }

            // Prepare elements to insert if they don't already exist
            $elements_to_insert = [];
            if (!$animation_exists) {
                $elements_to_insert[] = $this->animation;
            }
            if (!$speed_exists) {
                $elements_to_insert[] = $this->animation_speed;
            }
            if (!$animation_delay_exists) {
                $elements_to_insert[] = $this->animation_delay;
            }

            // If there are new elements to insert, find 'custom_css' index
            if (!empty($elements_to_insert)) {
                $custom_css_index = array_search('custom_css', array_column($style_settings, 'name'));

                if ($custom_css_index !== false) {
                    // Insert the new elements before 'custom_css'
                    array_splice($style_settings, $custom_css_index, 0, $elements_to_insert);
                } else {
                    // If 'custom_css' not found, append the new elements to the end
                    $style_settings = array_merge($style_settings, $elements_to_insert);
                }
            }

            // Update the style_settings in the settings array
            $settings['1']['style_settings'] = $style_settings;
            
            // Save the updated settings
            $user_page_block->settings = json_encode($settings);
            $user_page_block->save();

            $this->command->info("Animation settings updated for UserPageBlock ID: {$user_page_block->id}");
        }
    }
}
