<?php

declare(strict_types = 1);

namespace App\ComponentBuilder;

use App\Models\UserPageBlock;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Blade;
use Jenssegers\Agent\Facades\Agent;

class CallToAction extends ComponentBuilder
{
    public function __construct(private readonly int $userId)
    {
    }

    public function renderPage(UserPageBlock $userPageBlock): string
    {
        $settings = json_decode((data_get($userPageBlock, 'settings', null)));
        $layout_settings = $settings?$settings[0]->layout_settings:null;
        $style_settings = $settings?$settings[1]->style_settings:null;

        $agent = Agent::isMobile();
        $thumbnail = null;
        if($layout_settings && $layout_settings[0] && $layout_settings[0]->value == "image"){
            if($agent){
                if($layout_settings && $layout_settings[0] && $layout_settings[0]->options && $layout_settings[0]->options->image && $layout_settings[0]->options->image->value && $layout_settings[0]->options->image->value->mobile_thumbnail){
                    $thumbnail = $layout_settings[0]->options->image->value->mobile_thumbnail;
                } else if($layout_settings && $layout_settings[0] && $layout_settings[0]->options && $layout_settings[0]->options->image && $layout_settings[0]->options->image->value && $layout_settings[0]->options->image->value->path){
                    $thumbnail = $layout_settings[0]->options->image->value->path;
                } else{
                    $thumbnail = "/images/static/hero_bg_mobile.jpg";
                }
            }else{
                $thumbnail = $layout_settings[0]->options->image->value->path ?? "/images/static/hero_bg.jpg";
            }
        }
        $thumbnail = App::environment('local') ? asset($thumbnail) : secure_asset($thumbnail);
        $pageToRender = $userPageBlock->blockLayout->identifier;
        $componentIndex =  str_replace('=', '',base64_encode(strval($userPageBlock->id)));
        return Blade::render('builder.' . $pageToRender,
            compact('layout_settings','style_settings','componentIndex', 'thumbnail')
        );
    }
}
