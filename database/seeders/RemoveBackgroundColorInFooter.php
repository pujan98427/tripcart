<?php

namespace Database\Seeders;

use App\Models\Block;
use App\Models\UserPageBlock;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RemoveBackgroundColorInFooter extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $block = Block::where('identifier', 'footer')
            ->first();
        $decoded_style_settings = (json_decode($block->style_settings));
        // array_splice($decoded_style_settings, 0, 1);
        $decoded_style_settings[0]->default='#4A5578';
        $decoded_style_settings[0]->value='#4A5578';

        $final_data = json_encode($decoded_style_settings);
        $block->style_settings = $final_data;
        $block->save();


        $user_page_blocks = UserPageBlock::whereIn('block_layout_id',[2])->get();
        foreach($user_page_blocks as $user_page_block){
            $settings = json_decode($user_page_block->settings);
            $style_settings = $settings['1']->style_settings;
            array_splice($style_settings, 0, 1);
            $style_settings[0]->default='#4A5578';
            $style_settings[0]->value='#4A5578';
            $settings['1']->style_settings = $style_settings;
            $user_page_block->settings = json_encode($settings);
            $user_page_block->save();
        }
    }
}
