<?php

namespace App\Http\Controllers\Frontend;

use App\Enums\PageType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Frontend\CustomFormRequest;
use App\Http\Resources\Blog\PageResource;
use App\Http\Resources\SeoMapper;
use App\Mail\CustomForm;
use App\Mail\CustomFormAdmin;
use App\Models\Agency;
use App\Models\BlogPage;
use App\Models\CustomFormSetting;
use App\Models\Feature;
use App\Models\PageSeoSetting;
use App\Models\PageSocialSeoSetting;
use App\Models\Post;
use App\Services\Form\CustomFormService;
use App\Services\GalleryService;
use App\Services\UserPageBlock\UserPageBlockService;
use App\Traits\AgencyHomePage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class PageController extends Controller
{
    use AgencyHomePage;

    public function __construct(private readonly UserPageBlockService $userPageBlockService)
    {
    }

    public function showForm()
    {
        $agency = agency();
        $feature = Feature::where('agency_id', $agency->id)->first();
        $siteKey = Crypt::decryptString($feature->reCaptcha_site_key);
        $recaptchaVersion = json_decode($feature->reCaptcha_version)->value;
        return view('showRecpatchaForm', [
            'siteKey' => $siteKey,
            'recaptchaVersion' => $recaptchaVersion,
        ]);
    }
    public function verifyForm(Request $request): RedirectResponse
    {
        $agency = agency();
        $feature = Feature::where('agency_id', $agency->id)->first();
        $secretKey = Crypt::decryptString($feature->reCaptcha_secret_key);
        $response = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
            'secret' => $secretKey,
            'response' => $request['g-recaptcha-response'],
        ]);

        // dd($request['g-recaptcha-response']);
        session()->put([
            'payload' => $response->body(),
        ]);

        return redirect()->route('showRecaptchaForm');
    }

    
    public function index(Request $request): View|RedirectResponse
    {
        return $this->renderPage($request, PageType::HOME);
    }

    private function renderPage(Request $request, PageType $pageType): View|RedirectResponse
    {
        if (request()->has('redirect') && request('redirect') == '/verify-email') {
            return Redirect::to('/dashboard');
        }

        // the code to check if the domain exist or not if exist redirect to site else redirect to our main site
        $agency = Agency::with([
            'defaultOfManyMenu' => fn($q) => $q->with([
                'menus' => fn($q) => $q->with('submenus.submenus')->whereNull('parent_id'),
            ]),
        ])->filterByDomain()->first();

        if (!$agency) {
            return Redirect::to(env('APP_URL'));
        }

        $navigations = $agency->navigationMenuProvider();

        $renderedHtmlComponents = $this->userPageBlockService->renderPage($pageType, $agency->user_id);
        $domain                 = $agency->domain;
        $seoMataHeaders         = $this->seoMetaHeaders();
        return view('organization.home_builder', compact('domain', 'navigations', 'renderedHtmlComponents', 'seoMataHeaders'));
    }

    public function seoMetaHeaders()
    {
        $seoMataHeaders = [];
        if ($seoMataHeader = PageSeoSetting::filterByAgency()->filterByHome()->whereNull('seoable_id')->first()) {
            $seoMataHeader->socialSettings = PageSocialSeoSetting::with('galleries')->filterByAgency()->filterByHome()->whereNull('seoable_id')->get();
            $mapper                        = new SeoMapper();
            $seoMataHeaders                = $mapper->toArray($seoMataHeader);
        }
        return $seoMataHeaders;
    }

    public function show($slug)
    {
        $agency              = agency();
        $domain              = $agency->domain;
        $seo                 = $agency->user->seo;
        $agencyDomainURL     = agencyDomainURL();
        $site_url            = "$agencyDomainURL/$seo->activity";
        $breadcrumb_settings = ['enabled' => $seo->is_breadcrumb_enabled, 'separator' => $seo->breadcrumb_separator];

        $page = BlogPage::query()
            ->with(["seoSetting", "seoSocialSetting.galleries", "parent:id,slug,title"])
            ->whereSlug($slug)
            ->where('agency_id', $agency->id)
            ->wherePublished(true)
            ->first();

        if ($page) {
            if ($page->parent) {
                //check if url has parent slug/child slug format
                if (!\request()->route("trip")) {
                    abort(404);
                }
                $breadcrumbs = [
                    ['url' => $agencyDomainURL, 'label' => $seo->homepage_label ?: 'Home'],
                    ['url' => route("page.show", [$page->parent->slug]), 'label' => $page->parent->title],
                    ['url' => '#', 'label' => $page->title],
                ];
            } else {
                //check if url has is correct
                if (\request()->route("trip")) {
                    abort(404);
                }
                $breadcrumbs = [
                    ['url' => $agencyDomainURL, 'label' => $seo->homepage_label ?: 'Home'],
                    ['url' => '#', 'label' => $page->title],
                ];
            }

            $page->description    = json_encode(app(CustomFormService::class)->decodeDescription($page->description, \agency("id"), true));
            $page->featured_image = $page->galleries->count() ? GalleryService::getFullImagePathWithUser($page->galleries->first()->image, $agency->user_id) : null;
            $seoMataHeaders       = [];
            $seoMataHeader        = $page->seoSetting;
            if ($seoMataHeader) {
                $seoMataHeader->socialSettings = $page->seoSocialSetting;
                $mapper                        = new SeoMapper();
                $seoMataHeaders                = $mapper->toArray($seoMataHeader);
            }

            return view(
                'frontend.pages.show',
                [
                    'page'                => new PageResource($page, true),
                    'breadcrumbs'         => $breadcrumbs,
                    'breadcrumb_settings' => $breadcrumb_settings,
                    'site_url'            => $site_url,
                    'navigations'         => $agency->navigationMenuProvider(),
                    'seoMataHeaders'      => $seoMataHeaders,
                ]
            );
        } else {
            $post = Post::query()
                ->with(["seoSetting", "seoSocialSetting.galleries", "author", "postCategories:id,title,slug"])
                ->whereSlug($slug)
                ->where('agency_id', $agency->id)
                ->wherePublished(true)
                ->first();

            if (!$post) {
                abort(404);
            }

            $previousPost = Post::query()
                ->wherePublished(true)
                ->where('agency_id', $agency->id)
                ->where("created_at", "<", $post->created_at)
                ->latest("created_at")
                ->first();

            $nextPost = Post::query()
                ->wherePublished(true)
                ->where('agency_id', $agency->id)
                ->where("created_at", ">", $post->created_at)
                ->oldest("created_at")
                ->first();

            $relatedPosts = Post::query()
                ->wherePublished(true)
                ->where('agency_id', $agency->id)
                ->whereHas('postCategories', function ($q) use ($post) {
                    $q->whereIn('post_categories.id', $post->postCategories->pluck('id'));
                })
                ->where('posts.id', '!=', $post->id)
                ->latest('created_at')
                ->limit(3)
                ->get()
                ->map(function ($post) use ($agency) {
                    $post->featured_image = $post->galleries->count() ? GalleryService::getFullImagePathWithUser($post->galleries->first()->image, $agency->user_id) : null;

                    return $post;
                });

            if (!$post) {
                abort(404);
            }

            $breadcrumbs = [
                ['url' => $agencyDomainURL, 'label' => $seo->homepage_label ?: 'Home'],
                ['url' => route("agency.blog"), 'label' => $seo->post_label ?: 'Blog'],
                ['url' => '#', 'label' => $post->title],
            ];

            $seoMataHeaders = [];
            $seoMataHeader  = $post->seoSetting;
            if ($seoMataHeader) {
                $seoMataHeader->socialSettings = $post->seoSocialSetting;
                $mapper                        = new SeoMapper();
                $seoMataHeaders                = $mapper->toArray($seoMataHeader);
            }
            $post->featured_image = $post->galleries->count() ? GalleryService::getFullImagePathWithUser($post->galleries->first()->image, $agency->user_id) : null;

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
                ]
            );
        }
    }

    public function pageForm(CustomFormRequest $request)
    {
        dd($request->all());
        $customFormSetting = CustomFormSetting::query()->where("custom_form_id", $request->custom_form_id)->first();
        try {
            $agency = agency();
            $feature = Feature::where('agency_id', $agency->id)->first();
            if($feature->is_reCaptcha_enabled) {
                $secretKey = Crypt::decryptString($feature->reCaptcha_secret_key);
                $response = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
                    'secret' => $secretKey,
                    'response' => $request['g-recaptcha-response'],
                ]);
            }

            dd($request, $response->body(), $secretKey);
            Mail::to($request["email"])->queue(new CustomForm($customFormSetting, $request->all()));
            Mail::to($customFormSetting->admin_notification_to_address)->queue(new CustomFormAdmin($customFormSetting, $request->all()));
        } catch (\Exception $exception) {
            Log::channel('mail')->error($exception);
        }
        return back()->with('message', $customFormSetting->confirmation_message ?? "Submitted Successfully!");
    }
}
