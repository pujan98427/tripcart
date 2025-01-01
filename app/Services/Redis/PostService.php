<?php

namespace App\Services\Redis;

use App\Http\Resources\SeoMapper;
use App\Models\PageSeoSetting;
use App\Models\PageSocialSeoSetting;
use App\Models\Post;

class PostService
{
    public function loadRelations(Post $post): Post
    {
        return $post->load([
            'galleries',
            "postCategories" => function ($q) {
                $q->select(['post_categories.id', 'parent_id', 'title', 'slug'])
                    ->with([
                        'parentPostCategory' => function ($q) {
                            $q->select(['id', 'title', 'slug']);
                        }
                    ]);
            }
        ]);
    }


    public function seoMetaHeader()
    {
        $seoMataHeaders = [];
        $seoMataHeader  = PageSeoSetting::filterByAgency()
            ->filterByActivity()
            ->whereNull('seoable_id')
            ->first() ?: new \stdClass();

        $socialSettings = PageSocialSeoSetting::with('galleries')
            ->filterByAgency()
            ->filterByActivity()
            ->whereNull('seoable_id')
            ->get();

        if ($socialSettings) {
            $seoMataHeader->socialSettings = $socialSettings;
            $mapper                        = new SeoMapper();
            $seoMataHeaders                = $mapper->toArray($seoMataHeader);
        }
        return $seoMataHeaders;
    }
}
