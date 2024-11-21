<?php

namespace App\Http\Controllers\Preview;

use App\Http\Controllers\Controller;
use App\Http\Resources\Blog\PageResource;
use App\Http\Resources\SeoMapper;
use App\Models\BlogPage;
use App\Models\Post;
use App\Services\Form\CustomFormService;
use App\Services\GalleryService;
use App\Services\UserPageBlock\UserPageBlockService;
use App\Traits\AgencyHomePage;
use Illuminate\Http\Request;

class PageController extends Controller
{
    use AgencyHomePage;

    public function __construct(private readonly UserPageBlockService $userPageBlockService) {}

    public function show(Request $request, $slug)
    {
        $slug                = $request->route('slug');
        $parentSlug          = $request->route('parentSlug');
        $agency              = agency();
        $domain              = $agency->domain;
        $seo                 = data_get($agency, "seo");
        $agencyDomainURL     = agencyDomainURL();
        $site_url            = "$agencyDomainURL/$seo->page";
        $breadcrumb_settings = ['enabled' => $seo->is_breadcrumb_enabled, 'separator' => $seo->breadcrumb_separator];

        $page = BlogPage::query()
            ->with(["seoSetting", "seoSocialSetting.galleries", "parent:id,slug,title"])
            ->whereSlug($slug)
            ->where('agency_id', $agency->id)
            ->first();

        if ($page) {
            if ($page->published) {
                return redirect(route('page.show', $page->slug));
            }
            if (session()->has('agencyKey') && session('agencyKey') == sha1($page->agency_id)) {
                if ($page->parent) {
                    if ($parentSlug !== $page->parent->slug) {
                        abort(404);
                    }
                    $breadcrumbs = [
                        ['url' => $agencyDomainURL, 'label' => $seo->homepage_label ?: 'Home'],
                        ['url' => route("page.show", [$page->parent->slug]), 'label' => $page->parent->title],
                        ['url' => '#', 'label' => $page->title],
                    ];
                } else {
                    $breadcrumbs = [
                        ['url' => $agencyDomainURL, 'label' => $seo->homepage_label ?: 'Home'],
                        ['url' => '#', 'label' => $page->title],
                    ];
                }

                $customFormIds = [];
                if (!empty($description = json_decode($page->description, true))) {
                    $formIds       = collect($description["blocks"])->where("type", "customForm")->map(function ($block) {
                        return $block["data"]["customFormId"];
                    });
                    $customFormIds = $formIds->toArray();
                }

                $page->description    = json_encode(app(CustomFormService::class)->decodeDescription(
                    $page->description,
                    \agency("id"),
                    true
                ));
                $page->featured_image = $page->galleries->count() ? GalleryService::getFullImagePathWithUser(
                    $page->galleries->first()->image,
                    $agency->user_id
                ) : null;
                $seoMataHeaders       = [];
                $seoMataHeader        = $page->seoSetting?: new \stdClass();
                if ($page->seoSocialSetting) {
                    $seoMataHeader->socialSettings = $page->seoSocialSetting;
                    $mapper                        = new SeoMapper();
                    $seoMataHeaders                = $mapper->toArray($seoMataHeader);
                }

                return view(
                    'frontend.pages.show',
                    [
                        'page'                => new PageResource($page, true),
                        'customFormIds'       => $customFormIds,
                        'breadcrumbs'         => $breadcrumbs,
                        'breadcrumb_settings' => $breadcrumb_settings,
                        'site_url'            => $site_url,
                        'navigations'         => $agency->navigationMenuProvider(),
                        'seoMataHeaders'      => $seoMataHeaders,
                    ]
                );
            }
        } else {
            $post = Post::query()
                ->with(["seoSetting", "seoSocialSetting.galleries", "author", "postCategories:id,parent_id,title,slug"])
                ->whereSlug($slug)
                ->where('agency_id', $agency->id)
                ->first();
            if ($post) {
                if ($post->published) {
                    return redirect(route('page.show', $post->slug));
                }
                if (session()->has('agencyKey') && session('agencyKey') == sha1($post->agency_id)) {
                    $previousPost = Post::query()
                        ->where('agency_id', $agency->id)
                        ->where("created_at", "<", $post->created_at)
                        ->latest("created_at")
                        ->first();

                    $nextPost = Post::query()
                        ->where('agency_id', $agency->id)
                        ->where("created_at", ">", $post->created_at)
                        ->oldest("created_at")
                        ->first();

                    $relatedPosts = Post::query()
                        ->where('agency_id', $agency->id)
                        ->withWhereHas('postCategories', function ($q) use ($post) {
                            $q->whereIn('post_categories.id', $post->postCategories->pluck('id'));
                        })
                        ->where('posts.id', '!=', $post->id)
                        ->latest('created_at')
                        ->limit(3)
                        ->get()
                        ->map(function ($post) use ($agency) {
                            $post->featured_image = $post->galleries->count() ? GalleryService::getFullImagePathWithUser(
                                $post->galleries->first()->image,
                                $agency->user_id
                            ) : null;

                            return $post;
                        });

                    $breadcrumbs = [
                        ['url' => $agencyDomainURL, 'label' => $seo->homepage_label ?: 'Home'],
                        ['url' => route("agency.blog"), 'label' => $seo->post_label ?: 'Blog'],
                        ['url' => '#', 'label' => $post->title],
                    ];

                    $seoMataHeaders = [];
                    $seoMataHeader  = $post->seoSetting?: new \stdClass();
                    if ($post->seoSocialSetting) {
                        $seoMataHeader->socialSettings = $post->seoSocialSetting;
                        $mapper                        = new SeoMapper();
                        $seoMataHeaders                = $mapper->toArray($seoMataHeader);
                    }

                    $post->description = json_encode(app(CustomFormService::class)->decodeDescription(
                        $post->description,
                        \agency("id"),
                        true
                    ));
                    $customFormIds     = [];
                    if (!empty($description = json_decode($post->description, true))) {
                        $formIds       = collect($description["blocks"])->where("type", "customForm")->map(function ($block) {
                            return $block["data"]["customFormId"];
                        });
                        $customFormIds = $formIds->toArray();
                    }
                    $post->featured_image = $post->galleries->count() ? GalleryService::getFullImagePathWithUser(
                        $post->galleries->first()->image,
                        $agency->user_id
                    ) : null;

                    return view(
                        'frontend.posts.show',
                        [
                            'seo'                 => $seo,
                            'post'                => $post,
                            'previous_post'       => $previousPost,
                            'next_post'           => $nextPost,
                            'related_posts'       => $relatedPosts,
                            'breadcrumbs'         => $breadcrumbs,
                            'breadcrumb_settings' => $breadcrumb_settings,
                            'site_url'            => $site_url,
                            'domain'              => $domain,
                            'navigations'         => $agency->navigationMenuProvider(),
                            'seoMataHeaders'      => $seoMataHeaders,
                            'customFormIds'       => $customFormIds,
                        ]
                    );
                }
            }
        }
        abort(404);
    }
}
