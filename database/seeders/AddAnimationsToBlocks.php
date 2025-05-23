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

    private array $image_animation = [
        "type" => "select",
        "name" => "image_animation",
        "text" => "Image Animation",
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

    private array $order = ['animation', 'animation_speed', 'animation_delay', 'card_animation', 'image_animation'];

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Call the reusable function for each block identifier with specific animations
        $this->updateBlockAnimationSettings('hero', [
            'animation' => $this->animation,
            'animation_speed' => $this->animation_speed,
            'animation_delay' => $this->animation_delay
        ]);
        $this->updateBlockAnimationSettings('feature_section', [
            'animation' => $this->animation,
            'animation_speed' => $this->animation_speed,
            'card_animation' => $this->card_animation,
            'animation_delay' => $this->animation_delay,
        ]);
        $this->updateBlockAnimationSettings('tour_packages', [
            'animation' => $this->animation,
            'animation_speed' => $this->animation_speed,
            'card_animation' => $this->card_animation,
            'animation_delay' => $this->animation_delay,
        ]);
        $this->updateBlockAnimationSettings('destinations', [
            'animation' => $this->animation,
            'animation_speed' => $this->animation_speed,
            'card_animation' => $this->card_animation,
            'animation_delay' => $this->animation_delay,
        ]);
        $this->updateBlockAnimationSettings('activities', [
            'animation' => $this->animation,
            'animation_speed' => $this->animation_speed,
            'animation_delay' => $this->animation_delay,
            'card_animation' => $this->card_animation,
        ]);
        $this->updateBlockAnimationSettings('call_to_action', [
            'animation' => $this->animation,
            'animation_speed' => $this->animation_speed,
            'animation_delay' => $this->animation_delay,
        ]);
        $this->updateBlockAnimationSettings('about', [
            'animation' => $this->animation,
            'animation_speed' => $this->animation_speed,
            'animation_delay' => $this->animation_delay,
            'image_animation' => $this->image_animation,
        ]);
        $this->updateBlockAnimationSettings('clients_and_partners', [
            'animation' => $this->animation,
            'animation_speed' => $this->animation_speed,
            'animation_delay' => $this->animation_delay,
            'image_animation' => $this->image_animation,
        ]);
        $this->updateBlockAnimationSettings('blog', [
            'animation' => $this->animation,
            'animation_speed' => $this->animation_speed,
            'animation_delay' => $this->animation_delay,
            'card_animation' => $this->card_animation,
        ]);
        $this->updateBlockAnimationSettings('customer_reviews', [
            'animation' => $this->animation,
            'animation_speed' => $this->animation_speed,
            'animation_delay' => $this->animation_delay,
            'card_animation' => $this->card_animation,
        ]);

        // Update user page blocks with specific animations
        $this->updateUserPageBlocksSettings([3], [
            'animation' => $this->animation,
            'animation_speed' => $this->animation_speed,
            'animation_delay' => $this->animation_delay,
        ]);
        $this->updateUserPageBlocksSettings([5], [
            'animation' => $this->animation,
            'animation_speed' => $this->animation_speed,
            'card_animation' => $this->card_animation,
            'animation_delay' => $this->animation_delay,
        ]);
        $this->updateUserPageBlocksSettings([4, 20, 21, 22], [
            'animation' => $this->animation,
            'animation_speed' => $this->animation_speed,
            'card_animation' => $this->card_animation,
            'animation_delay' => $this->animation_delay,
        ]);
        $this->updateUserPageBlocksSettings([6, 18, 19], [
            'animation' => $this->animation,
            'animation_speed' => $this->animation_speed,
            'card_animation' => $this->card_animation,
            'animation_delay' => $this->animation_delay,
        ]);
        $this->updateUserPageBlocksSettings([7, 17], [
            'animation' => $this->animation,
            'animation_speed' => $this->animation_speed,
            'animation_delay' => $this->animation_delay,
            'card_animation' => $this->card_animation,
        ]);
        $this->updateUserPageBlocksSettings([8], [
            'animation' => $this->animation,
            'animation_speed' => $this->animation_speed,
            'animation_delay' => $this->animation_delay,
        ]);
        $this->updateUserPageBlocksSettings([10, 14, 15], [
            'animation' => $this->animation,
            'animation_speed' => $this->animation_speed,
            'animation_delay' => $this->animation_delay,
            'image_animation' => $this->image_animation,
        ]);
        $this->updateUserPageBlocksSettings([11], [
            'animation' => $this->animation,
            'animation_speed' => $this->animation_speed,
            'animation_delay' => $this->animation_delay,
            'image_animation' => $this->image_animation,
        ]);
        $this->updateUserPageBlocksSettings([9, 16], [
            'animation' => $this->animation,
            'animation_speed' => $this->animation_speed,
            'animation_delay' => $this->animation_delay,
            'card_animation' => $this->card_animation,
        ]);
        $this->updateUserPageBlocksSettings([35], [
            'animation' => $this->animation,
            'animation_speed' => $this->animation_speed,
            'animation_delay' => $this->animation_delay,
            'card_animation' => $this->card_animation,
        ]);
    }

    /**
     * Updates the style_settings of a block with animation options.
     *
     * @param string|null $blockIdentifier The identifier of the block to update.
     * @return void
     * @throws \InvalidArgumentException If identifier is not provided
     */
    private function updateBlockAnimationSettings(string $blockIdentifier, array $animationSettings): void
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

        // Remove existing animation settings
        $style_settings = array_filter($decoded_style_settings, function($setting) {
            return !in_array($setting['name'], ['animation', 'animation_speed', 'animation_delay', 'card_animation', 'image_animation']);
        });

        // Add the new settings in the specified order
        $orderedSettings = [];
        foreach ($this->order as $settingName) {
            if (isset($animationSettings[$settingName])) {
                $orderedSettings[] = $animationSettings[$settingName];
            }
        }

        // If there are new elements to insert, find 'custom_css' index
        $custom_css_index = array_search('custom_css', array_column($style_settings, 'name'));

        if ($custom_css_index !== false) {
            array_splice($style_settings, $custom_css_index, 0, $orderedSettings);
        } else {
            $style_settings = array_merge($orderedSettings, $style_settings);
        }

        // Encode the settings back to JSON and save the block
        $block->style_settings = json_encode($style_settings, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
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
    private function updateUserPageBlocksSettings(array $blockLayoutIds, array $animationSettings): void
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

            // Remove existing animation settings
            $style_settings = array_filter($style_settings, function($setting) {
                return !in_array($setting['name'], ['animation', 'animation_speed', 'animation_delay', 'card_animation', 'image_animation']);
            });

            // Add the new settings in the specified order
            $orderedSettings = [];
            foreach ($this->order as $settingName) {
                if (isset($animationSettings[$settingName])) {
                    $orderedSettings[] = $animationSettings[$settingName];
                }
            }

            // If there are new elements to insert, find 'custom_css' index
            $custom_css_index = array_search('custom_css', array_column($style_settings, 'name'));

            if ($custom_css_index !== false) {
                array_splice($style_settings, $custom_css_index, 0, $orderedSettings);
            } else {
                $style_settings = array_merge($orderedSettings, $style_settings);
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
