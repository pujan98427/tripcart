<?php

namespace App\Http\Controllers\Frontend;

use App\Enums\PageType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Frontend\CustomFormRequest;
use App\Http\Resources\Blog\PageResource;
use App\Http\Resources\SeoMapper;
use App\Jobs\GenerateSitemap;
use App\Mail\CustomFormAdmin;
use App\Models\Agency;
use App\Models\BlogPage;
use App\Models\CustomForm;
use App\Models\CustomFormField;
use App\Models\CustomFormSetting;
use App\Models\Feature;
use App\Models\PageSeoSetting;
use App\Models\PageSocialSeoSetting;
use App\Models\Post;
use App\Services\Email\EmailContentFormattingService;
use App\Services\Form\CustomFormService;
use App\Services\GalleryService;
use App\Services\UserPageBlock\UserPageBlockService;
use App\Traits\AgencyHomePage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\File;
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

    public function index(Request $request): View|RedirectResponse
    {
        return $this->renderPage($request, PageType::HOME);
    }


    public function sitemap()
    {
        $agency = agency();
        // Define the path to the sitemap file inside the public folder
        $path = public_path("sitemap/{$agency->domain}/sitemap.xml");

        // Check if the file exists
        if (!File::exists($path)) {
            GenerateSitemap::dispatch($agency->domain);
        }

        // Get the sitemap file content
        $sitemapContent = File::get($path);

        // Return the sitemap content as an XML response
        return response($sitemapContent, 200)
            ->header('Content-Type', 'application/xml');
    }

    public function robots()
    {
        $lines = [
            'User-agent: *',
            'Disallow: /vendor/',
            'Disallow: /storage/',
            'Disallow: /public/',
            'Disallow: /resources/',
            'Disallow: /config/',
            'Disallow: /database/',
            'Disallow: /tests/',
            'Disallow: /node_modules/',
            'Disallow: /composer.lock',
            'Disallow: /package.json',
            'Disallow: /artisan',
            'Disallow: /webpack.mix.js',
            'Disallow: /server.php',
            'Disallow: /routes/',
            'Disallow: /logs/',
            'Disallow: /bootstrap/',  
            '',
            'Allow: /',
            'Allow: /public/index.php',
            'Allow: /public/build/',
            'Allow: /public/css/',
            'Allow: /public/js/',
            'Allow: /public/images/',
            'Allow: /public/fonts/',
            '',
            'Sitemap: '.secureURL("sitemap.xml")
        ];
        $content = implode("\n", $lines);

        return response($content, 200)
            ->header('Content-Type', 'text/plain');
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
        return view('organization.home_builder',
            compact('domain', 'navigations', 'renderedHtmlComponents', 'seoMataHeaders'));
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
            ->wherePublished(true)
            ->first();

        if ($page) {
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

            $page->description    = json_encode(app(CustomFormService::class)->decodeDescription($page->description,
                \agency("id"), true));
            $page->featured_image = $page->galleries->count() ? GalleryService::getFullImagePathWithUser($page->galleries->first()->image,
                $agency->user_id) : null;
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
                    'customFormIds'       => $customFormIds,
                    'breadcrumbs'         => $breadcrumbs,
                    'breadcrumb_settings' => $breadcrumb_settings,
                    'site_url'            => $site_url,
                    'navigations'         => $agency->navigationMenuProvider(),
                    'seoMataHeaders'      => $seoMataHeaders,
                ]
            );
        } else {
            $post = Post::query()
                ->with(["seoSetting", "seoSocialSetting.galleries", "author", "postCategories:id,parent_id,title,slug"])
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
                ->withWhereHas('postCategories', function ($q) use ($post) {
                    $q->whereIn('post_categories.id', $post->postCategories->pluck('id'));
                })
                ->where('posts.id', '!=', $post->id)
                ->latest('created_at')
                ->limit(3)
                ->get()
                ->map(function ($post) use ($agency) {
                    $post->featured_image = $post->galleries->count() ? GalleryService::getFullImagePathWithUser($post->galleries->first()->image,
                        $agency->user_id) : null;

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

            $post->description = json_encode(app(CustomFormService::class)->decodeDescription($post->description,
                \agency("id"), true));
            $customFormIds     = [];
            if (!empty($description = json_decode($post->description, true))) {
                $formIds       = collect($description["blocks"])->where("type", "customForm")->map(function ($block) {
                    return $block["data"]["customFormId"];
                });
                $customFormIds = $formIds->toArray();
            }
            $post->featured_image = $post->galleries->count() ? GalleryService::getFullImagePathWithUser($post->galleries->first()->image,
                $agency->user_id) : null;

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

    public function contact()
    {
        $agency          = agency();
        $seo             = data_get($agency, "seo");
        $agencyDomainURL = agencyDomainURL();

        $breadcrumb_settings = ['enabled' => $seo->is_breadcrumb_enabled, 'separator' => $seo->breadcrumb_separator];

        $breadcrumbs = [
            ['url' => $agencyDomainURL, 'label' => $seo->homepage_label ?: 'Home'],
            ['url' => '#', 'label' => "Contact"],
        ];

        $customFormId = CustomForm::query()
            ->where('agency_id', $agency->id)
            ->where('slug', 'contact')
            ->first()?->id;

        if (!$customFormId) {
            abort(404);
        }

        $customFormFields = app(CustomFormService::class)->customFormFields("id", $customFormId, $agency->id);
        $siteKey          = null;
        $recaptchaVersion = null;
        $feature          = Feature::where('agency_id', $agency->id)->first();
        if ($feature && $feature->reCaptcha_version) {
            $siteKey          = $feature->is_reCaptcha_enabled ? Crypt::decryptString($feature->reCaptcha_site_key) : null;
            $recaptchaVersion = $feature->is_reCaptcha_enabled ? json_decode($feature->reCaptcha_version)->value : null;
        }
        $renderForFrontend = true;
        $html              = view("fields", compact('customFormFields', 'renderForFrontend', 'siteKey', 'recaptchaVersion'))->render();

        return view(
            'frontend.pages.contact',
            [
                'content'            => $html,
                'customFormId'       => $customFormId,
                'breadcrumbs'         => $breadcrumbs,
                'breadcrumb_settings' => $breadcrumb_settings,
                'navigations'         => $agency->navigationMenuProvider(),
            ]
        );
    }


    public function pageForm(CustomFormRequest $request)
    {
        $customFormSetting = CustomFormSetting::query()->where("custom_form_id", $request["custom_form_id"])->first();
        $agency            = $customFormSetting->customForm->agency;
        $customFormFields = CustomFormField::query()
            ->where("custom_form_id", $request["custom_form_id"])
            ->pluck( "label", "slug");
        try {
            if ($customFormSetting) {
                Mail::to($customFormSetting->admin_notification_to_address)->queue(new CustomFormAdmin($customFormSetting, $request->all(), $agency, $customFormFields));
                EmailContentFormattingService::sendMail($customFormSetting, $request->all(), $agency, $customFormFields);
            }
        } catch (\Exception $exception) {

            Log::channel('mail')->error($exception);
        }
        return back()->with('message', $customFormSetting->confirmation_message ?? "Submitted Successfully!");
    }
}
