<?php

namespace Database\Seeders;

use App\Models\UserPageBlock;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TextColorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $textColor = (object) array(
            "type"=>"color_picker",
            "text" => "Text Color",
            "name"=>"text_color",
            "value"=>"#4A5578",
            "default"=>"#4A5578",
            "classes"=>'py-3',
        );

        $user_page_blocks = UserPageBlock::whereIn('block_layout_id',[2])->get();
        foreach($user_page_blocks as $user_page_block){
            $settings = json_decode($user_page_block->settings);
            $style_settings = $settings['1']->style_settings;
            //check the length of the style_settings and if its 1 then add the textColor to the style_settings
            if(count($style_settings) == 1){
                //add the textColor to the style_settings at 0 index
                array_splice($style_settings, 0, 0, array($textColor));
                $settings['1']->style_settings = $style_settings;
                $user_page_block->settings = json_encode($settings);
                $user_page_block->save();
            }
        }
    }
}
