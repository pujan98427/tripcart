<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Resources\Post\PostResource;
use App\Models\Agency;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;

class PostController extends Controller
{
    public function index(Request $request, string $domain)
    {
        $agency = Agency::where('domain', $domain)->first();
        $seo = $agency->user->seo;
        $url = env('HOSTING_DOMAIN_URL');
        $site_url = "https://$domain.$url/$seo->activity";
        $breadcrumb_settings = ['enabled' => $seo->is_breadcrumb_enabled, 'separator' => $seo->breadcrumb_separator];
        $breadcrumbs = [
            ['url' => "https://$domain.$url", 'label' => $seo->homepage_label ?: 'Home'],
            ['url' => '#', 'label' => 'Posts'],
        ];
        $posts = Post::filteredPostListByUserId($agency->user_id);
        return view(
            'frontend.posts.index',
            [
                'posts' => $posts,
                'breadcrumbs' => $breadcrumbs,
                'breadcrumb_settings' => $breadcrumb_settings,
                'site_url' => $site_url,
                'navigations' => $agency->navigationMenuProvider()
            ]
        );
    }
    public function show(string $domain,$slug)
    {
        $agency = Agency::where('domain', $domain)->first();
        $seo = $agency->user->seo; 
        $url = env('HOSTING_DOMAIN_URL');
        $site_url = "https://$domain.$url/$seo->activity";
        $breadcrumb_settings = ['enabled' => $seo->is_breadcrumb_enabled, 'separator' => $seo->breadcrumb_separator];
        $breadcrumbs = [
            ['url' => "https://$domain.$url", 'label' => $seo->homepage_label ?: 'Home'],
            ['url' => '#', 'label' => 'Posts'],
        ];
        // $posts = Post::filteredPostListByUserId($agency->user_id);
        return view(
            'frontend.posts.show',
            [
                // 'posts' => $posts,
                'breadcrumbs' => $breadcrumbs,
                'breadcrumb_settings' => $breadcrumb_settings,
                'site_url' => $site_url,
                'navigations' => $agency->navigationMenuProvider()
            ]
        );
    }
}
