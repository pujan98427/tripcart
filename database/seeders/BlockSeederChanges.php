<?php

namespace Database\Seeders;

use App\Models\Block;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BlockSeederChanges extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $blocks = Block::get();
        foreach ($blocks as $block) {
            if ($block->identifier === 'feature_section') {
                $layout_settings = json_decode($block->layout_settings, true);
                // Check if features array exists
                if (isset($layout_settings[2]['features'])) {
                    foreach ($layout_settings[2]['features'] as $index => &$feature) {
                        if ($feature[0]['value'] === 'plane-up' 
                            && $feature[2]['value'] === 'Best Price Guarantee'
                            && $feature[3]['value'] === 'Discover diverse destinations tailored to your interests through our user-friendly platform.') {
                            switch ($index) {
                                case 0:
                                    $feature[0]['value'] = 'dollar-sign';
                                    $feature[2]['value'] = 'Best Price Guarantee';
                                    $feature[3]['value'] = 'Enjoy the lowest prices on all your travel bookings, backed by our price match promise.';
                                    break;
                                case 1:
                                    $feature[0]['value'] = 'thumbs-up';
                                    $feature[2]['value'] = 'Trusted Reviews';
                                    $feature[3]['value'] = 'Read genuine feedback from fellow travellers to help you make informed decisions.';
                                    break;
                                case 2:
                                    $feature[0]['value'] = 'headset';
                                    $feature[2]['value'] = '24/7 Support';
                                    $feature[3]['value'] = 'Get assistance anytime, anywhere with our dedicated support team available around the clock.';
                                    break;
                            }
                        }
                    }
                }
                // Save updated layout settings
                $block->layout_settings = json_encode($layout_settings);
                $block->save();
            }
            if ($block->identifier === 'tour_packages') {
                $layout_settings = json_decode($block->layout_settings, true);
                if ($layout_settings && $layout_settings[5] && $layout_settings[5]['value'] == null) {
                    $layout_settings[5]['value'] = "/tours/ ";
                }
            }
            if ($block->identifier === 'destinations') {
                $layout_settings = json_decode($block->layout_settings, true);
                if ($layout_settings && $layout_settings[6] && $layout_settings[6]['value'] == null) {
                    $layout_settings[5]['value'] = "/destinations/ ";
                }
            }
            if ($block->identifier === 'activities') {
                $layout_settings = json_decode($block->layout_settings, true);
                if ($layout_settings && $layout_settings[5] && $layout_settings[5]['value'] == null) {
                    $layout_settings[5]['value'] = "/activities/ ";
                }
            }
            if ($block->identifier === 'blog') {
                $layout_settings = json_decode($block->layout_settings, true);
                if ($layout_settings && $layout_settings[5] && $layout_settings[5]['value'] == null) {
                    $layout_settings[5]['value'] = "/blogs/ ";
                }
            }
        }
    }
}
