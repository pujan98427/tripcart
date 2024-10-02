<?php

declare(strict_types = 1);

namespace App\ComponentBuilder;

use App\Models\UserPageBlock;
use App\Services\BuilderFrontendService;
use Illuminate\Support\Facades\Blade;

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
        $thumbnail = BuilderFrontendService::getThumbnail($layout_settings);
        $pageToRender = $userPageBlock->blockLayout->identifier;
        $componentIndex =  str_replace('=', '',base64_encode(strval($userPageBlock->id)));
        return Blade::render('builder.' . $pageToRender,
            compact('layout_settings','style_settings','componentIndex', 'thumbnail')
        );
    }
}
