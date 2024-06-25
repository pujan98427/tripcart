<?php

declare(strict_types = 1);

namespace App\ComponentBuilder;

use App\Models\Post;
use App\Models\UserPageBlock;
use App\Services\GalleryService;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Blade;

class Blog extends ComponentBuilder
{
    public function __construct(private readonly int $userId)
    {
    }

    public function renderPage(UserPageBlock $userPageBlock): string
    {
        $count = 3;
        $settings = $userPageBlock->settings;

        $seoPostSlug = $userPageBlock->user->seo->post;
        $settings = $userPageBlock->settings?json_decode($userPageBlock->settings):null;
        $layout_settings = $settings?$settings[0]->layout_settings:null;
        $style_settings = $settings?$settings[1]->style_settings:null;
        $pageToRender = $userPageBlock->blockLayout->identifier;
        if ($pageToRender) {
            $count = $pageToRender=='blog_default'?3:5;
            if ($layout_settings && $layout_settings[2] && $layout_settings[2]->value == 'latest_posts') {
                $paginated_posts = Post::with(["galleries", "postCategories:id,title,slug"])
                    ->whereUserId($this->userId)
                    ->where('agency_id', auth()->user()->agency_id)
                    ->wherePublished(true)
                    ->latest()
                    ->take($count)
                    ->get();
            } else {
                if ($layout_settings && $layout_settings[2] && $layout_settings[2]->posts_id) {
                    $post_ids = Arr::pluck($layout_settings[2]->posts_id, 'id');
                    $paginated_posts = Post::with(["galleries", "postCategories:id,title,slug"])
                    ->whereUserId($this->userId)
                    ->where('agency_id', auth()->user()->agency_id)
                    ->wherePublished(true)
                    ->whereIn('id', $post_ids)
                    ->take($count)
                    ->when($post_ids, function ($query) use ($post_ids) {
                        $order = implode(',', array_map('intval', $post_ids));
                        return $query->orderByRaw("FIELD(id, $order)");
                    })
                    ->get();
                }else{
                    $paginated_posts = Post::with(["galleries", "postCategories:id,title,slug"])
                    ->whereUserId($this->userId)
                    ->where('agency_id', auth()->user()->agency_id)
                    ->wherePublished(true)
                    ->latest()
                    ->take($count)
                    ->get();
                }
            }
            $posts = collect($paginated_posts)->map(function ($post) {
                $description = json_decode($post->description, true);
                $post->blocks = is_array($description) ? $description["blocks"] : [];
                //            remove html tags and get first 55 characters for short description
                $post->short_description =  strip_tags(substr(collect($post->blocks)->where("type", "paragraph")->first()["data"]["text"] ?? "", 0, 55)) ;
                $post->featured_image = $post->galleries->count() ? GalleryService::getFullImagePathWithUser($post->galleries->first()->image, $this->userId) : null;
                return $post;
            });
            $componentIndex =  str_replace('=', '',base64_encode(strval($userPageBlock->id)));
            return Blade::render('builder.' . $pageToRender,
                compact('posts', 'settings', 'seoPostSlug','layout_settings','style_settings','componentIndex')
            );
        }else{
            return Blade::render('builder.blog_default');
        }
    }
}