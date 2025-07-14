<?php

namespace Database\Seeders;

use App\Models\Block;
use App\Models\UserPageBlock;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AddSocialIconColorInMidFooter extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $block = Block::where('identifier', 'mid_footer')->first();
        $decoded_style_settings = (json_decode($block->style_settings));

        $social_icon_color = (object) array(
            'type'=>'color_picker',
            'name'=>'social_icon_color',
            'value'=>'#ffffff',
            'text'=>'Social Icon Color',
            'default'=>'#ffffff',
            'classes'=>'border-b my-4',
        );

        // Remove existing social_icon_color if present
        $decoded_style_settings = array_filter($decoded_style_settings, function($setting) {
            return !isset($setting->name) || $setting->name !== 'social_icon_color';
        });
        $decoded_style_settings = array_values($decoded_style_settings); // Re-index array

        array_splice($decoded_style_settings, 2, 0, array($social_icon_color));
        $final_data = json_encode($decoded_style_settings);
        $block->style_settings = $final_data;
        $block->save();

        $user_page_blocks = UserPageBlock::whereIn('block_layout_id', [13, 29, 30])->get();
        foreach($user_page_blocks as $user_page_block){
            $settings = json_decode($user_page_block->settings);
            $style_settings = $settings['1']->style_settings;

            // Remove existing social_icon_color if present
            $style_settings = array_filter($style_settings, function($setting) {
                return !isset($setting->name) || $setting->name !== 'social_icon_color';
            });
            $style_settings = array_values($style_settings); // Re-index array

            array_splice($style_settings, 2, 0, array($social_icon_color));
            $settings['1']->style_settings = $style_settings;
            $user_page_block->settings = json_encode($settings);
            $user_page_block->save();
        }
    }
}
