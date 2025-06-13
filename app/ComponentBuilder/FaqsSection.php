<?php

declare(strict_types = 1);

namespace App\ComponentBuilder;

use App\Models\UserPageBlock;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Log;
use App\ComponentBuilder\Settings\FAQsLayoutSettings;
use App\ComponentBuilder\Settings\FAQsStyleSettings;

class FaqsSection extends ComponentBuilder
{
    private FAQsLayoutSettings $layoutSettings;
    private FAQsStyleSettings $styleSettings;


    public function renderPage(UserPageBlock $userPageBlock): string
    {
        Log::info('FaqsSection renderPage method called', ['block_id' => $userPageBlock->id]);
        $settings = $userPageBlock->settings;
        $settings = json_decode((data_get($userPageBlock, 'settings', null)));
        $pageToRender = data_get($userPageBlock, 'blockLayout.identifier');
        $componentIndex =  str_replace('=', '',base64_encode(strval($userPageBlock->id)));
        return Blade::render(
            'builder.' . $pageToRender,
            compact('settings','componentIndex')
        );

    }
}