<?php

declare(strict_types = 1);

namespace App\ComponentBuilder;

use App\Models\UserPageBlock;
use Illuminate\Support\Facades\Blade;

class FeatureSection extends ComponentBuilder
{

    public function renderPage(UserPageBlock $userPageBlock): string
    {
        $settings = $userPageBlock->settings;
        $settings = json_decode((data_get($userPageBlock, 'settings', null)));
        $layout_settings = $settings?$settings[0]->layout_settings:null;
        if (isset($layout_settings[2]->features)) {
            $iconList = file_get_contents(public_path('icons/icons.json'));
            $icons = json_decode($iconList, true);
            foreach ($layout_settings[2]->features as $feature) {
                if (isset($feature[0]->value)) {
                    $singleIcon = 'fas fa-' . $feature[0]->value;
                    $feature[0]->path = $icons[$singleIcon]['path'];
                    $feature[0]->viewBox = $icons[$singleIcon]['viewBox'];
                }
            }
        }
        $style_settings = $settings?$settings[1]->style_settings:null;
        $pageToRender = data_get($userPageBlock, 'blockLayout.identifier');
        $componentIndex =  str_replace('=', '',base64_encode(strval($userPageBlock->id)));
        return Blade::render(
            'builder.' . $pageToRender,
            compact('layout_settings','style_settings','componentIndex')
        );
    }
}
