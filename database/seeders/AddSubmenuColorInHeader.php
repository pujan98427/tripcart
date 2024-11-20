<?php

namespace Database\Seeders;

use App\Models\Block;
use App\Models\UserPageBlock;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AddSubmenuColorInHeader extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $block = Block::where('identifier', 'header')
            ->first();
        $decoded = (json_decode($block->style_settings));
        //add a new variable after navigation_menu in the decoded array
        $newArray = (object) array(
            'type'=>'color_picker',
            'name'=>'navigation_sub_menu',
            'value'=>'#000000',
            'text'=>'Navigation Submenu',
            'default'=>'#000000',
            'classes'=>'border-b my-4',
        );
        array_splice($decoded, 4, 0, array($newArray));
        $final_data = json_encode($decoded);
        $block->style_settings = $final_data;
        $block->save();

        $user_page_blocks = UserPageBlock::whereIn('block_layout_id',[1,23,24,25,26])->get();
        foreach($user_page_blocks as $user_page_block){
            $settings = json_decode($user_page_block->settings);
            $style_settings = $settings['1']->style_settings;
            array_splice($style_settings, 4, 0, array($newArray));
            $settings['1']->style_settings = $style_settings;
            $user_page_block->settings = json_encode($settings);
            $user_page_block->save();
        }
    }
}
