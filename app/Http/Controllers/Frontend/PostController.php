<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Agency;
use App\Models\Post;
use App\Services\BuilderFrontendService;
use App\Services\GalleryService;
use App\Traits\AgencyHomePage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Jenssegers\Agent\Facades\Agent;

class PostController extends Controller
{
    use AgencyHomePage;
    public function blog(Request $request): View|RedirectResponse
    {
        $agency = Agency::with([
            'defaultOfManyMenu' => fn($q) => $q->with([
                'menus' => fn($q) => $q->with('submenus.submenus')->whereNull('parent_id'),
            ]),
        ])->filterByDomain()->first();
        if (is_null($agency)){
            $agency = agency();
        }
        $domain = $agency->domain;
        $navigations = $agency->navigationMenuProvider();
        $seo = $agency->user->seo;
        $home_page_url = $this->useAgencyHomePage($agency);
        $breadcrumb_settings = ['enabled' => $seo->is_breadcrumb_enabled, 'separator' => $seo->breadcrumb_separator];
        $breadcrumbs = [
            [
                'url'   => $home_page_url,
                'label' => $seo->homepage_label ?: 'Home',
            ],
            [
                'url'   => null,
                'label' => "Blog",
            ],
        ];

        $paginated_posts = Post::with(["galleries", "postCategories:id,parent_id,title,slug"])
            ->where('agency_id', $agency->id)
            ->wherePublished(true)
            ->latest()
            ->paginate(config('travel-sass.search_per_page'));
        $posts = collect($paginated_posts->items())->map(function ($post) use ($agency) {
            $featuredImage = null;
            $postGallery = $post->galleries->first();
            if($postGallery && $postGallery->image){
                if($postGallery->mobile_thumbnail && Agent::isMobile()){
                    $featuredImage = BuilderFrontendService::getImageSrcBasedOnEnv($postGallery->mobile_thumbnail);
                }else{
                    $featuredImage = GalleryService::getFullImagePathWithUser($postGallery->image, $agency->user_id);
                }
            }
            $description = json_decode($post->description, true);
            $post->blocks = is_array($description) ? $description["blocks"] : [];
            //            remove html tags and get first 55 characters for short description
            $post->short_description =  strip_tags(substr(collect($post->blocks)->where("type", "paragraph")->first()["data"]["text"] ?? "", 0, 120)) ;
            $post->featured_image = $post->galleries->count() ? $featuredImage : null;
            return $post;
        });

        return view('livewire.blogs', compact('navigations', 'domain', 'breadcrumb_settings', 'breadcrumbs', 'posts', 'paginated_posts'));
    }
}
