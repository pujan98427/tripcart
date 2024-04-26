<?php

declare(strict_types = 1);

namespace App\ComponentBuilder;

use App\Models\UserPageBlock;
use App\Repositories\TripRepository;
use Illuminate\Support\Facades\Blade;

class Hero extends ComponentBuilder
{
    public function __construct(
        private readonly int $userId
    ) {
    }

    public function renderPage(UserPageBlock $userPageBlock): string
    {
        $settings = $userPageBlock->settings?json_decode($userPageBlock->settings):null;
        $layout_settings = $settings?$settings[0]->layout_settings:null;
        $style_settings = $settings?$settings[1]->style_settings:null;

        $pageToRender = $userPageBlock->blockLayout->identifier;
        $componentIndex = base64_encode(strval($userPageBlock->id));
        return Blade::render(
            'builder.' . $pageToRender,
            compact('layout_settings', 'style_settings','componentIndex')
        );
    }
}
