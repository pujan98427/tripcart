<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Agency;
use App\Models\Post;
use App\Services\GalleryService;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index(Request $request, string $domain)
    {
        $agency              = Agency::where('domain', $domain)->first();
        $seo                 = $agency->user->seo;
        $url                 = env('HOSTING_DOMAIN_URL');
        $site_url            = "https://$domain.$url/$seo->activity";
        $breadcrumb_settings = ['enabled' => $seo->is_breadcrumb_enabled, 'separator' => $seo->breadcrumb_separator];
        $breadcrumbs         = [
            ['url' => "https://$domain.$url", 'label' => $seo->homepage_label ?: 'Home'],
            ['url' => '#', 'label' => 'Posts'],
        ];
        $posts               = Post::filteredPostListByUserId($agency->user_id);

        return view(
            'frontend.posts.index',
            [
                'posts'               => $posts,
                'breadcrumbs'         => $breadcrumbs,
                'breadcrumb_settings' => $breadcrumb_settings,
                'site_url'            => $site_url,
                'navigations'         => $agency->navigationMenuProvider(),
            ]
        );
    }

    public function show(string $domain, $slug)
    {
        $agency              = Agency::where('domain', $domain)->first();
        $seo                 = $agency->user->seo;
        $url                 = env('HOSTING_DOMAIN_URL');
        $site_url            = "https://$domain.$url/$seo->activity";
        $breadcrumb_settings = ['enabled' => $seo->is_breadcrumb_enabled, 'separator' => $seo->breadcrumb_separator];

        $post = Post::query()
            ->with(["author:id,first_name,last_name", "postCategories:id,title"])
            ->whereSlug($slug)
            ->first();
        if (!$post) {
            abort(404);
        }

        $breadcrumbs          = [
            ['url' => "https://$domain.$url", 'label' => $seo->homepage_label ?: 'Home'],
            ['url' => route("agency.blog", $domain), 'label' => $seo->post_label ?: 'Posts'],
            ['url' => '#', 'label' => $post->title],
        ];
        $description          = json_decode($post->description, true);
        $post->description = $description;
        $post->blocks         = is_array($description) ? $description["blocks"] : [];
        $post->featured_image = $post->galleries->count() ? GalleryService::getFullImagePath($post->galleries->first()->image) : null;

        return view(
            'frontend.posts.show',
            [
                'post'                => $post,
                'breadcrumbs'         => $breadcrumbs,
                'breadcrumb_settings' => $breadcrumb_settings,
                'site_url'            => $site_url,
                'navigations'         => $agency->navigationMenuProvider(),
            ]
        );
    }
    public function customDomainIndex(Request $request)
    {
        $url = request()->getHttpHost();
        $agency = Agency::where('custom_domain', "https://$url")->first();
        $domain = $agency->domain;
        $seo                 = $agency->user->seo;
        $home_page_url = $this->useAgencyHomePage('', $agency);
        $breadcrumb_settings = ['enabled' => $seo->is_breadcrumb_enabled, 'separator' => $seo->breadcrumb_separator];
        $breadcrumbs         = [
            ['url' => $home_page_url, 'label' => $seo->homepage_label ?: 'Home'],
            ['url' => '#', 'label' => 'Posts'],
        ];
        $posts               = Post::filteredPostListByUserId($agency->user_id);

        return view(
            'frontend.posts.index',
            [
                'posts'               => $posts,
                'breadcrumbs'         => $breadcrumbs,
                'breadcrumb_settings' => $breadcrumb_settings,
                'site_url'            => $home_page_url,
                'navigations'         => $agency->navigationMenuProvider(),
            ]
        );
    }

    public function customDomainShow($slug)
    {
        $url = request()->getHttpHost();
        $agency = Agency::where('custom_domain', "https://$url")->first();
        $domain = $agency->domain;
        $seo                 = $agency->user->seo;
        $home_page_url = $this->useAgencyHomePage('', $agency);
        $breadcrumb_settings = ['enabled' => $seo->is_breadcrumb_enabled, 'separator' => $seo->breadcrumb_separator];

        $post = Post::query()
            ->with(["author:id,first_name,last_name", "postCategories:id,title"])
            ->whereSlug($slug)
            ->first();
        if (!$post) {
            abort(404);
        }

        $breadcrumbs          = [
            ['url' => "$home_page_url", 'label' => $seo->homepage_label ?: 'Home'],
            ['url' => route("agency.blog", $domain), 'label' => $seo->post_label ?: 'Posts'],
            ['url' => '#', 'label' => $post->title],
        ];
        $description          = json_decode($post->description, true);
        $post->description = $description;
        $post->blocks         = is_array($description) ? $description["blocks"] : [];
        $post->featured_image = $post->galleries->count() ? GalleryService::getFullImagePath($post->galleries->first()->image) : null;

        return view(
            'frontend.posts.show',
            [
                'post'                => $post,
                'breadcrumbs'         => $breadcrumbs,
                'breadcrumb_settings' => $breadcrumb_settings,
                'site_url'            => $home_page_url,
                'navigations'         => $agency->navigationMenuProvider(),
            ]
        );
    }
}
