<?php

namespace Database\Seeders;

use App\Models\Block;
use App\Models\UserPageBlock;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AddLinkToSiteLogoInHeader extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $block = Block::where('identifier', 'header')
            ->first();
        $decoded_layout_settings = (json_decode($block->layout_settings));

        $linkLogo = (object) array(
           "type"=>"field_group",
            "text" => "Link Logo/Title to External Site",
            "name"=>"link_logo",
            "fields" => [
                [
                    "type"=>"switch_toggle",
                    "name"=>"show_link_logo",
                    "text" => "Enable URL Redirect",
                    "value" => false,
                    "description" => "Enable if you want to redirect customers to an external website when they click the title/logo of your website.",
                    "classes"=>'my-2',
                ],
                [
                    "type"=>"url",
                    "name"=>"link_logo_url",
                    "text" => "External Site URL",
                    "value" => null,
                    "classes"=>'my-2',
                ],
            ],
            "classes"=>'border-b my-4',
        );
        array_splice($decoded_layout_settings, 6, 0, array($linkLogo));
        $final_data = json_encode($decoded_layout_settings);
        $block->layout_settings = $final_data;
        $block->save();

        $user_page_blocks = UserPageBlock::whereIn('block_layout_id',[1,23,24,25,26])->get();
        foreach($user_page_blocks as $user_page_block){
            $settings = json_decode($user_page_block->settings);
            $layout_settings = $settings['0']->layout_settings;
            array_splice($layout_settings, 6, 0, array($linkLogo));
            $settings['0']->layout_settings = $layout_settings;
            $user_page_block->settings = json_encode($settings);
            $user_page_block->save();
        }
    }
}
