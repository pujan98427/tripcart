<?php

declare(strict_types = 1);

namespace App\ComponentBuilder;

use App\Models\Seo;
use App\Models\TripActivity;
use App\Models\TripDestination;
use App\Models\UserPageBlock;
use App\Repositories\TripRepository;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Blade;
use Jenssegers\Agent\Facades\Agent;

class Hero extends ComponentBuilder
{
    public function __construct(
        private readonly int $userId
    ) {
    }

    public function renderPage(UserPageBlock $userPageBlock): string
    {
        $userSeo = Seo::select(['trip'])->where('agency_id', data_get($userPageBlock, 'user.agency_id'))->first();
        $userDestinations = TripDestination::select(['id','name', 'slug', 'parent_id', 'agency_id'])->where('agency_id', data_get($userPageBlock, 'user.agency_id'))->orderBy('parent_id')->get()->groupBy(function($item) {
            if ($item['parent_id'] != null && $item['parent_id'] != $item['id']) {
                return $item['parent_id'];
            } else {
                return $item['id'];
            }
        })->toArray();

        $userActivities = TripActivity::select(['name', 'slug', 'agency_id'])->where('agency_id', data_get($userPageBlock, 'user.agency_id'))->get()->toArray();

        $settings = json_decode((data_get($userPageBlock, 'settings', null)));
        $layout_settings = $settings?$settings[0]->layout_settings:null;
        $style_settings = $settings?$settings[1]->style_settings:null;

        $agent = Agent::isMobile();
        $thumbnail = null;
        if($layout_settings && $layout_settings[0] && $layout_settings[0]->value == "image"){
            if($agent){
                if($layout_settings && $layout_settings[0] && $layout_settings[0]->options && $layout_settings[0]->options->image && $layout_settings[0]->options->image->value && $layout_settings[0]->options->image->value->mobile_thumbnail){
                    $thumbnail = DIRECTORY_SEPARATOR . $layout_settings[0]->options->image->value->mobile_thumbnail;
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

        $pageToRender = data_get($userPageBlock, 'blockLayout.identifier');
        $componentIndex =  str_replace('=', '',base64_encode(strval($userPageBlock->id)));
        $dateLists = generateMonthlyArray();
        return Blade::render(
            'builder.' . $pageToRender,
            compact('layout_settings', 'style_settings','componentIndex', 'userDestinations', 'userActivities', 'userSeo','dateLists', 'thumbnail')
        );
    }
}
