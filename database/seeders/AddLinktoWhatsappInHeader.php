<?php

namespace Database\Seeders;

use App\Models\Block;
use App\Models\UserPageBlock;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AddLinktoWhatsappInHeader extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $block = Block::where('identifier', 'header')
            ->first();
        $decoded_layout_settings = (json_decode($block->layout_settings));

        $whatsappLink = (object) array(
            "type"=>"switch_toggle",
            "name"=>"whatsapp_link",
            "text" => "Link to WhatsApp",
            "value" => false,
            "description" => "Enable this option to automatically convert regular phone numbers into WhatsApp link",
            "classes"=>'border-b my-4',
        );
        array_splice($decoded_layout_settings, 9, 0, array($whatsappLink));
        $final_data = json_encode($decoded_layout_settings);
        $block->layout_settings = $final_data;
        $block->save();

        $user_page_blocks = UserPageBlock::whereIn('block_layout_id',[1,23,24,25,26])->get();
        foreach($user_page_blocks as $user_page_block){
            $settings = json_decode($user_page_block->settings);
            $layout_settings = $settings['0']->layout_settings;
            array_splice($layout_settings, 9, 0, array($whatsappLink));
            $settings['0']->layout_settings = $layout_settings;
            $user_page_block->settings = json_encode($settings);
            $user_page_block->save();
        }
    }
}
