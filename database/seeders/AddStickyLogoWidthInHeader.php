<?php

namespace Database\Seeders;

use App\Models\Block;
use App\Models\UserPageBlock;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AddStickyLogoWidthInHeader extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $block = Block::where('identifier', 'header')
            ->first();
        $decoded_style_settings = (json_decode($block->style_settings));

        $stickyLogoWidth = (object) array(
            'text'=>'Sticky Logo Width',
            'value'=>'100',
            'default'=>'100',
            "max"=>300,
            'name'=>'sticky_logo_width',
        );

        $decoded_style_settings[0]->options->sticky_logo_width = $stickyLogoWidth;
        $final_data = json_encode($decoded_style_settings);
        $block->style_settings = $final_data;
        $block->save();

        $user_page_blocks = UserPageBlock::whereIn('block_layout_id',[1,23,24,25,26])->get();
        foreach($user_page_blocks as $user_page_block){
            $settings = json_decode($user_page_block->settings);
            $style_settings = $settings['1']->style_settings;
            //
            $style_settings[0]->options->sticky_logo_width = $stickyLogoWidth;
            $settings['1']->style_settings = $style_settings;
            $user_page_block->settings = json_encode($settings);
            $user_page_block->save();
        }
    }
}
