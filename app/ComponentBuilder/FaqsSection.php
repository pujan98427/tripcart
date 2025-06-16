<?php

declare(strict_types = 1);

namespace App\ComponentBuilder;

use App\Models\UserPageBlock;
use Illuminate\Support\Facades\Blade;
use App\ComponentBuilder\Settings\FAQsLayoutSettings;
use App\ComponentBuilder\Settings\FAQsStyleSettings;

class FaqsSection extends ComponentBuilder
{
    private FAQsLayoutSettings $layoutSettings;
    private FAQsStyleSettings $styleSettings;

    public function renderPage(UserPageBlock $userPageBlock): string
    {
        $settings = $userPageBlock->settings;
        $settings = json_decode((data_get($userPageBlock, 'settings', null)));
        $this->layoutSettings = FAQsLayoutSettings::fromArray($settings[0]?->layout_settings ?? null);
        $this->styleSettings = FAQsStyleSettings::fromArray($settings[1]?->style_settings ?? null);
        $pageToRender = data_get($userPageBlock, 'blockLayout.identifier');
        $componentIndex =  str_replace('=', '',base64_encode(strval($userPageBlock->id)));
        return Blade::render(
            'builder.' . $pageToRender,
            [
                'styleSettings' => $this->styleSettings,
                'layoutSettings' => $this->layoutSettings,
                'componentIndex' => $componentIndex,
            ]
        );

    }
}