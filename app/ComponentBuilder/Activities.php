<?php

declare(strict_types = 1);

namespace App\ComponentBuilder;

use App\Models\UserPageBlock;
use App\Repositories\ActivityRepository;
use App\Services\Redis\Client\RedisService;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Blade;

class Activities extends ComponentBuilder
{
    public function __construct(
        private readonly ActivityRepository $activityRepository,
        private readonly RedisService $redisService,
        private readonly int $userId
    ) {
    }

    public function renderPage(UserPageBlock $userPageBlock): string
    {
        $settings = $userPageBlock->settings;

        $seoActivitySlug = data_get($userPageBlock, 'agency.seo.activity','activities');
        $settings = json_decode((data_get($userPageBlock, 'settings', null)));
        $layout_settings = $settings?$settings[0]->layout_settings:null;
        $style_settings = $settings?$settings[1]->style_settings:null;
        $componentIndex =  str_replace('=', '',base64_encode(strval($userPageBlock->id)));
        //cache to retrieve
        $activities = $this->redisService->get("homepage-activities-list-$componentIndex");
        if (!$activities) {
            if ($layout_settings && $layout_settings[3]->activities_id) {
                $activities_id = Arr::pluck($layout_settings[3]->activities_id, 'id');
                $activities = $this->activityRepository->getActivities($this->userId,$activities_id);
            }
            else {
                $activities = $this->activityRepository->getActivities($this->userId);
            }
            $this->redisService->set("homepage-activities-list-$componentIndex", $activities);
        }
        $pageToRender = data_get($userPageBlock, 'blockLayout.identifier');
        return Blade::render(
            'builder.' . $pageToRender,
            compact('activities', 'settings', 'seoActivitySlug', 'layout_settings','style_settings','componentIndex')
        );
    }
}
