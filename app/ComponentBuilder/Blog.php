<?php

declare(strict_types = 1);

namespace App\ComponentBuilder;

use App\Models\Post;
use App\Models\UserPageBlock;
use App\Services\GalleryService;
use App\Services\Redis\Client\RedisService;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Blade;

class Blog extends ComponentBuilder
{
    public function __construct(private readonly int $userId,
    private readonly RedisService $redisService,
    )
    {
    }

    public function renderPage(UserPageBlock $userPageBlock): string
    {
        $count = 3;
        $settings = $userPageBlock->settings;
        $agencyId = userAgency('id') ?? agency('id');

        $seoPostSlug = data_get($userPageBlock, 'agency.seo.post','blog');
        $settings = json_decode(data_get($userPageBlock, 'settings', null));
        $layout_settings = $settings?$settings[0]->layout_settings:null;
        $style_settings = $settings?$settings[1]->style_settings:null;
        $pageToRender = data_get($userPageBlock, 'blockLayout.identifier');
        if ($pageToRender) {
            $componentIndex =  str_replace('=', '',base64_encode(strval($userPageBlock->id)));
            $count = $pageToRender=='blog_default'?3:5;
            $posts = $this->redisService->get("homepage-post-list-$componentIndex");
            if (!$posts) {
                if ($layout_settings && $layout_settings[2] && $layout_settings[2]->value == 'latest_posts') {
                    $paginated_posts = Post::with(["galleries","defaultImage","defaultImage.image", "postCategories:id,title,slug"])
                        ->where('agency_id', $agencyId)
                        ->wherePublished(true)
                        ->latest()
                        ->take($count)
                        ->get();
                } else {
                    if ($layout_settings && $layout_settings[2] && $layout_settings[2]->posts_id) {
                        $post_ids = Arr::pluck($layout_settings[2]->posts_id, 'id');
                        $paginated_posts = Post::with(["galleries","defaultImage","defaultImage.image", "postCategories:id,title,slug"])
                        ->where('agency_id', $agencyId)
                        ->wherePublished(true)
                        ->whereIn('id', $post_ids)
                        ->take($count)
                        ->when($post_ids, function ($query) use ($post_ids) {
                            $order = implode(',', array_map('intval', $post_ids));
                            return $query->orderByRaw("FIELD(id, $order)");
                        })
                        ->get();
                    }else{
                        $paginated_posts = Post::with(["galleries","defaultImage","defaultImage.image", "postCategories:id,title,slug"])
                        ->where('agency_id', $agencyId)
                        ->wherePublished(true)
                        ->latest()
                        ->whereIn('id', [])
                        ->take($count)
                        ->get();
                    }
                }
                $posts = collect($paginated_posts)->map(function ($post) {
                    $description = $post->description ? json_decode($post->description, true) : [];
                    //            remove html tags and get first 210 characters for short description
                    $post->short_description =  strip_tags(substr(collect($description["blocks"] ?? [])->where("type", "paragraph")->first()["data"]["text"] ?? "", 0, 210)) ;
                    $post->featured_image = $post->galleries->count() ? GalleryService::getFullStorageImagePath($post->galleries->first()->full_path) : null;
                    return $post;
                });
                $this->redisService->set("homepage-post-list-$componentIndex", $posts);
                $posts = $this->redisService->get("homepage-post-list-$componentIndex");
            }
            return Blade::render('builder.' . $pageToRender,
                compact('posts', 'settings', 'seoPostSlug','layout_settings','style_settings','componentIndex')
            );
        }else{
            return Blade::render('builder.blog_default');
        }
    }
}
