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
            },
            "seoSetting",
            "seoSocialSetting",
            "author"
        ]);
    }


    public function seoMetaHeader(Post $post)
    {
        $seoMataHeaders = [];
        $seoMataHeader  = $post->seoSetting ?: new \stdClass();
        if ($post->seoSocialSetting) {
            $seoMataHeader->socialSettings = $post->seoSocialSetting;
            $mapper                        = new SeoMapper();
            $seoMataHeaders                = $mapper->toArray($seoMataHeader);
        }
        return $seoMataHeaders;
    }
}
