<?php

declare(strict_types = 1);

namespace App\ComponentBuilder;

use App\Models\Seo;
use App\Models\TripActivity;
use App\Models\TripDestination;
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
        $userSeo = Seo::select(['trip'])->where('user_id', $userPageBlock->user->id)->where('agency_id', $userPageBlock->user->agency_id)->first();
        $userDestinations = TripDestination::select(['id','name', 'slug', 'parent_id', 'agency_id'])->where('user_id', $userPageBlock->user->id)->where('agency_id', $userPageBlock->user->agency_id)->orderBy('parent_id')->get()->groupBy(function($item) {
            if ($item['parent_id'] != null && $item['parent_id'] != $item['id']) {
                return $item['parent_id'];
            } else {
                return $item['id'];
            }
        })->toArray();

        $userActivities = TripActivity::select(['name', 'slug', 'agency_id'])->where('user_id', $userPageBlock->user->id)->where('agency_id', $userPageBlock->user->agency_id)->get()->toArray();

        $settings = $userPageBlock->settings?json_decode($userPageBlock->settings):null;
        $layout_settings = $settings?$settings[0]->layout_settings:null;
        $style_settings = $settings?$settings[1]->style_settings:null;

        $pageToRender = $userPageBlock->blockLayout->identifier;
        $componentIndex =  str_replace('=', '',base64_encode(strval($userPageBlock->id)));
        return Blade::render(
            'builder.' . $pageToRender,
            compact('layout_settings', 'style_settings','componentIndex', 'userDestinations', 'userActivities', 'userSeo')
        );
    }
}
