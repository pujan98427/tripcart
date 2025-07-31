<?php

namespace App\Http\Controllers\Frontend;

use App\CacheService\BlogPageCacheService;
use App\CacheService\PostCacheService;
use App\CacheService\TranslationCacheService;
use App\Enums\PageType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Frontend\CustomFormRequest;
use App\Http\Resources\Blog\PageResource;
use App\Http\Resources\SeoMapper;
use App\Mail\CustomFormAdmin;
use App\Models\Agency;
use App\Models\BlogPage;
use App\Models\CustomFormField;
use App\Models\CustomFormSetting;
use App\Models\Lead;
use App\Models\PageSeoSetting;
use App\Models\PageSocialSeoSetting;
use App\Models\Post;
use App\Services\BuilderFrontendService;
use App\Services\Email\EmailContentFormattingService;
use App\Services\Form\CustomFormService;
use App\Services\Redis\Client\RedisService;
use App\Services\UserPageBlock\UserPageBlockService;
use App\Traits\AgencyHomePage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;
use Illuminate\Support\Facades\Config;
use App\Models\EmailIntegration;
use App\Models\Feature;
use App\Services\BlogPage\PageService;
use App\Services\Redis\Client\RedisService as ClientRedisService;
use Illuminate\Mail\Mailer;
use Symfony\Component\Mailer\Transport\Smtp\EsmtpTransport;
class PageController extends Controller
{
    use AgencyHomePage;

    public function __construct(
        private readonly UserPageBlockService $userPageBlockService,
        private readonly RedisService $redisService,
        private readonly TranslationCacheService $translationService
    ) {}

    public function index(Request $request): View|RedirectResponse
    {
        return $this->renderPage($request, PageType::HOME);
    }


    public function sitemap()
    {
        $agency = agency();
        // Define the path to the sitemap file inside the public folder
        $path = public_path("sitemap/{$agency->domain}/sitemap.xml");
        // GenerateSitemap::dispatch($agency->domain);
        if (File::exists($path)) {
            $sitemapContent = File::get($path);
            return response($sitemapContent, 200)
                ->header('Content-Type', 'application/xml');
        }
        return response()->json(['error' => 'Sitemap not found'], 404);
    }

    public function robots()
    {
        $lines = [
            'User-agent: *',
        ];
        if (app()->environment('production') && !isDomain()) {
            $lines[] = 'Disallow: /config/';
            $lines[] = 'Disallow: /storage/';
            $lines[] = 'Disallow: /login/';
            $lines[] = 'Disallow: /register/';
            $lines[] = 'Disallow: /system-logs/';
            $lines[] = 'Disallow: /forget-password/';
            $lines[] = 'Disallow: /password-notification/';
            $lines[] = 'Disallow: /verify-email/';
            $lines[] = 'Disallow: /agency-info/';
            $lines[] = 'Disallow: /checkout/';
            $lines[] = 'Disallow: /cdn-cgi/l/email-protection';
            $lines[] = 'Allow: /';
            $lines[] = 'Sitemap: ' . secureURL("sitemap.xml");
        } else {
            $lines[] = 'Disallow: /';
        }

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
        $agency = agency();

        if (!$agency) {
            return Redirect::to(env('APP_URL'));
        }


        $renderedHtmlComponents = $this->userPageBlockService->renderPage($pageType, $agency->user_id);
        $domain                 = $agency->domain;
        $seoMataHeaders         = $this->seoMetaHeaders();
        $agencyTitle            = $agency->title;
        return view(
            'organization.home_builder',
            compact('domain', 'renderedHtmlComponents', 'seoMataHeaders', 'agencyTitle')
        );
    }

    public function seoMetaHeaders()
    {
        $seoMataHeaders = [];
        $seoMataHeader  = PageSeoSetting::filterByAgency()->filterByHome()->whereNull('seoable_id')->first() ?: new \stdClass();
        $socialSettings = PageSocialSeoSetting::with('galleries')->filterByAgency()->filterByHome()->whereNull('seoable_id')->get();
        if ($socialSettings) {
            $seoMataHeader->socialSettings = $socialSettings;
            $mapper                        = new SeoMapper();
            $seoMataHeaders                = $mapper->toArray($seoMataHeader);
        }
        return $seoMataHeaders;
    }

    public function show(Request $request, $any)
    {
        $segments            = explode('/', trim($any, '/'));
        $slug                 = end($segments);
        $agency              = agency();
        $seo                 = data_get($agency, "seo");

        if (!isset($seo->page) || !$seo->page) {
            (new ClientRedisService)->delete('agency');
            $agency              = agency();
            $seo                 = data_get($agency, "seo");
        }

        $domain              = $agency->domain;
        $agencyDomainURL     = agencyDomainURL();
        $site_url            = "$agencyDomainURL/$seo->page";
        $breadcrumb_settings = ['enabled' => $seo->is_breadcrumb_enabled, 'separator' => $seo->breadcrumb_separator];
        $isPreview           = explode('/', $request->path())[0] == "preview";

        if ($isPreview && !session()->has('guest_session_id')) {
            abort(404);
        }

        // Try to resolve full page path based on hierarchy
        $page = $this->resolvePageBySlug($slug, $agency);

        if ($page && gettype($page) == 'object' && get_class($page) === BlogPage::class) {
            if ((bool) $page['published'] == !$isPreview) {
                $parentSlugs = PageService::getBreadcrumbFromParents($page);
                $breadcrumbs = [
                    ['url' => $agencyDomainURL, 'label' => $seo->homepage_label ?: 'Home'],
                ];
                foreach ($parentSlugs as $parent) {
                    $breadcrumbs[] = [
                        'url'   => url($parent['slug']),
                        'label' => $parent['name'],
                    ];
                }
                $breadcrumbs[] = ['url' => '#', 'label' => $page->title];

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
                $page->featured_image = $page->galleries->count() ? BuilderFrontendService::getFeaturedImage(
                    $page->galleries->first(),
                    $agency->user_id
                ) : null;
                $seoMataHeaders       = $page->seoMetaHeaders;

                $pageable = [
                    'id'   => $page->id,
                    'type' => BlogPage::class,
                ];
                $faq_schemas = editorToFAQs($page?->description);

                return view(
                    'frontend.pages.show',
                    [
                        'pageable'            => $pageable,
                        'page'                => new PageResource($page, true),
                        'customFormIds'       => $customFormIds,
                        'breadcrumbs'         => $breadcrumbs,
                        'breadcrumb_settings' => $breadcrumb_settings,
                        'site_url'            => $site_url,
                        'seoMataHeaders'      => $seoMataHeaders,
                        'faq_schemas'         => $faq_schemas,
                    ]
                );
            }
        } else {
            $postCacheService = new PostCacheService();
            $post             = $this->redisService->get("posts-$slug");
            if (!$post) {
                $post = Post::query()
                    ->where('agency_id', $agency->id)
                    ->whereSlug($slug)
                    ->first();
                if ($post) {
                    $postCacheService->cacheSinglePost($post);
                    $post = $this->redisService->get("posts-$slug");
                }
            }
        }

        if (!$post || !is_null($segments[-2] ?? null)) {
            abort(404);
        }

        // Try resolving post if page not found
        $post = $this->resolvePostBySlug($slug, $agency);

        if ($post && get_class($post) === Post::class && get_class($post) === Post::class && is_null($segments[-2] ?? null)) {
            if ((bool) $post['published'] == !$isPreview) {
                $previousPost   = $post->previousPost;
                $nextPost       = $post->nextPost;
                $relatedPosts   = $post->relatedPosts;
                $seoMataHeaders = $post->seoMetaHeaders;
                $breadcrumbs = [
                    ['url' => $agencyDomainURL, 'label' => $seo->homepage_label ?: 'Home'],
                    ['url' => route("agency.blog"), 'label' => $seo->post_label ?: translation('Blog')],
                    ['url' => '#', 'label' => $post->title],
                ];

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
                $post->featured_image = $post->galleries->count() ? BuilderFrontendService::getFeaturedImage(
                    $post->galleries->first(),
                    $agency->user_id
                ) : null;

                $pageable = [
                    'id'   => $post->id,
                    'type' => Post::class,
                ];
                $faq_schemas = editorToFAQs($post?->description);

                return view(
                    'frontend.posts.show',
                    [
                        'pageable'            => $pageable,
                        'seo'                 => $seo,
                        'post'                => $post,
                        'previous_post'       => $previousPost,
                        'next_post'           => $nextPost,
                        'related_posts'       => $relatedPosts,
                        'breadcrumbs'         => $breadcrumbs,
                        'breadcrumb_settings' => $breadcrumb_settings,
                        'site_url'            => $site_url,
                        'domain'              => $domain,
                        'seoMataHeaders'      => $seoMataHeaders,
                        'customFormIds'       => $customFormIds,
                        'faq_schemas'         => $faq_schemas,
                    ]
                );
            }
        }
        abort(404);
    }

    public function pageForm(CustomFormRequest $request)
    {
        $customFormSetting = CustomFormSetting::query()->where("custom_form_id", $request["custom_form_id"])->first();
        $agency            = $customFormSetting->customForm->agency;
        $customFormFields  = CustomFormField::query()
            ->where("custom_form_id", $request["custom_form_id"])
            ->pluck("label", "slug");

        // Extract known fields
        $leadData = $request->only(['name', 'email', 'custom_form_id', 'pageable_id', 'pageable_type']);

        // Extract other fields
        $otherDetails = $request->except(['name', 'email', 'custom_form_id', '_token', 'pageable_id', 'pageable_type']);

        // Save the lead with other details
        Lead::query()->create([
            'name'           => $leadData['name'],
            'email'          => $leadData['email'],
            'pageable_id'    => $leadData['pageable_id'],
            'pageable_type'  => $leadData['pageable_type'],
            'custom_form_id' => $leadData['custom_form_id'],
            'agency_id'      => $agency->id,
            'other_details'  => json_encode((object) $otherDetails),
        ]);

        try {
            if ($customFormSetting && $customFormSetting->reply_to && $customFormSetting->from_name) {
                EmailContentFormattingService::sendMail(
                    $customFormSetting,
                    $request->except(['pageable_id', 'pageable_type']),
                    $agency,
                    $customFormFields
                );

                $user            = $agency->user;
                $userIntegration = EmailIntegration::select([
                    'integration_type',
                    'sender_name',
                    'sender_email'
                ])->where('agency_id', $agency->id)->first();
                if ($userIntegration) {
                    if ($userIntegration && $userIntegration->integration_type == 'other') {
                        $smtpConfig                           = $agency->smtp;
                        $sender_information['sender_address'] = $userIntegration->sender_email;
                        $encryption = strtolower($smtpConfig->encryption ?? '');
                        $isSsl = $encryption === 'ssl';
                        $port = isset($smtpConfig->port) ? intval($smtpConfig->port) : ($isSsl ? 465 : 587);
                        $smtpTransport = new EsmtpTransport(
                            $smtpConfig->host,
                            $port,
                            $isSsl
                        );
                        $smtpTransport->setUsername($smtpConfig->username);
                        $smtpTransport->setPassword($smtpConfig->password);
                    } else {
                        // throw new \Exception("Other smtp integration not found");
                        $mail_config = config('travel-sass.secondary_smtp_config');
                        $sender_information['sender_address'] = $mail_config['from_address'];
                        $encryption = strtolower($mail_config['encryption'] ?? '');
                        $isSsl = $encryption === 'ssl';
                        $port = isset($mail_config['port']) ? intval($mail_config['port']) : ($isSsl ? 465 : 587);
                        $smtpTransport = new EsmtpTransport(
                            $mail_config['host'],
                            $port,
                            $isSsl
                        );
                        $smtpTransport->setUsername($mail_config['username']);
                        $smtpTransport->setPassword($mail_config['password']);
                    }
                }
                if ($userIntegration && $userIntegration->integration_type == 'other') {
                    $mailer = new Mailer(
                        'dynamic_smtp',
                        app('view'),
                        $smtpTransport,
                        app('events')
                    );
                    $mailer->to($customFormSetting->admin_notification_to_address)->send(new CustomFormAdmin(
                        $customFormSetting,
                        $request->except(['pageable_id', 'pageable_type']),
                        $agency,
                        $customFormFields
                        ));
                }else{
                    throw new \Exception("Other smtp integration not found");
                }
            }
        } catch (\Exception $exception) {
            Log::channel('mail')->error($exception);
        }
        return back()->with('message', $customFormSetting->confirmation_message ?? "Submitted Successfully!");
    }

    /**
     * Helper Functions
     */
    // Resolve Page by Slug
    protected function resolvePageBySlug($slug, $agency)
    {
        $blogPageCacheService = new BlogPageCacheService();
        $page = $this->redisService->get("blog-pages-$slug");
        if (!$page) {
            $page = BlogPage::query()
                ->with(["seoSetting", "seoSocialSetting.galleries", "parent:id,slug,title"])
                ->whereSlug($slug)
                ->where('agency_id', $agency->id)
                ->first();
            if ($page) {
                $blogPageCacheService->cacheSingleBlogPage($page);
                $page = $this->redisService->get("blog-pages-$slug");
            }
        }
        return $page;
    }

    // Resolve Post by Slug
    protected function resolvePostBySlug(string $slug, $agency)
    {
        $postCacheService = new PostCacheService();
        $post             = $this->redisService->get("posts-$slug");
        if (!$post) {
            $post = Post::query()
                ->where('agency_id', $agency->id)
                ->whereSlug($slug)
                ->first();
            if ($post) {
                $postCacheService->cacheSinglePost($post);
                $post = $this->redisService->get("posts-$slug");
            }
        }
        return $post;
    }
}
