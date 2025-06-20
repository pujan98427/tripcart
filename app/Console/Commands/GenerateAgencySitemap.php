<?php

namespace App\Console\Commands;

use App\Models\Agency;
use App\Models\BlogPage;
use App\Models\Post;
use App\Models\PostCategory;
use App\Models\Seo;
use App\Models\Trip;
use App\Models\TripActivity;
use App\Models\TripDestination;
use App\Models\User;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Route;
use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;
use Illuminate\Console\Command;

class GenerateAgencySitemap extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:generate-agency-sitemap {agency_id}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate the sitemap of specific agency if/when the urgency is required';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $agencyId = $this->argument('agency_id');
        $agency = Agency::findOrFail($agencyId);
        $this->processAgencySitemap($agency);
    }

    private function processAgencySitemap(Agency $agency)
    {
        $domain = $this->getDomain($agency);

        // Create the directory structure for the sitemap.
        $this->createSitemapDirectory($agency->domain);

        // Create a new instance of the sitemap.
        $sitemap = Sitemap::create();

        // Retrieve all routes for the sitemap.
        $routes = Route::getRoutes();

        // Add dynamic and static routes to the sitemap.
        $this->addDynamicRoutesToSitemap($sitemap, $agency, $domain);
        $this->addStaticRoutesToSitemap($sitemap, $routes, $domain);

        // Write the sitemap to a file in the appropriate directory.
        $sitemap->writeToFile(public_path("sitemap/{$agency->domain}/sitemap.xml"));
    }

    private function getDomain(Agency $agency): string
    {
        if ($agency->has_custom_domain && $agency->custom_domain) {
            $customDomain = preg_replace("/^http(s)?:\/\//", "", $agency->custom_domain);
            return "https://{$customDomain}";
        }
        return "https://{$agency->domain}." . env('HOSTING_DOMAIN_URL');
    }

    private function createSitemapDirectory(string $domain): void
    {
        $directory = public_path("sitemap/{$domain}");

        if (!File::exists($directory)) {
            File::makeDirectory($directory, 0777, true, true);
        }
    }

    private function addDynamicRoutesToSitemap(Sitemap $sitemap, Agency $agency, string $domain): void
    {
        $seo = Seo::where('agency_id', $agency->id)->first();

        $seoTrip        = data_get($seo, 'trip');
        $seoDestination = data_get($seo, 'destination');
        $seoActivity    = data_get($seo, 'activity');
        $seoCategory    = data_get($seo, 'post_category');
        $seoPost        = data_get($seo, 'post');

        $this->addSeoRoutesToSitemap(
            $sitemap,
            $seoTrip,
            $seoDestination,
            $seoActivity,
            $seoCategory,
            $seoPost,
            $domain
        );
        $this->addTripsToSitemap($sitemap, $agency, $seoTrip, $domain);
        $this->addDestinationsToSitemap($sitemap, $agency, $seoDestination, $domain);
        $this->addActivitiesToSitemap($sitemap, $agency, $seoActivity, $domain);
        $this->addPostCategoriesToSitemap($sitemap, $agency, $seoCategory, $domain);
        $this->addPostsToSitemap($sitemap, $agency, $domain);
        $this->addBlogPagesToSitemap($sitemap, $agency, $domain);
        $this->addUsersToSitemap($sitemap, $agency, $domain);
    }

    private function addStaticRoutesToSitemap(Sitemap $sitemap, $routes, string $domain): void
    {
        foreach ($routes as $route) {
            $uri     = $route->uri();
            $methods = $route->methods();

            if ($this->shouldAddRouteToSitemap($uri, $methods)) {
                $url = $this->formatUrl($domain, $uri);
                $sitemap->add(
                    Url::create($url)
                        ->setPriority(0.8)
                        ->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY)
                );
            }
        }
    }

    private function addPostsToSitemap(Sitemap $sitemap, Agency $agency, string $domain): void
    {
        $posts = Post::where(['agency_id' => $agency->id, 'published' => true])->get(['slug']);

        foreach ($posts as $post) {
            $url = $this->formatUrl($domain, "/{$post->slug}");
            $sitemap->add(
                Url::create($url)
                    ->setPriority(0.8)
                    ->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY)
            );
        }
    }

    private function addUsersToSitemap(Sitemap $sitemap, Agency $agency, string $domain): void
    {
        $users = User::where(['agency_id' => $agency->id, 'is_active' => true])->get(['slug']);

        foreach ($users as $user) {
            $url = $this->formatUrl($domain, "/author/{$user->slug}");
            $sitemap->add(
                Url::create($url)
                    ->setPriority(0.8)
                    ->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY)
            );
        }
    }

    private function addSeoRoutesToSitemap(
        Sitemap $sitemap,
        $seoTrip,
        $seoDestination,
        $seoActivity,
        $seoCategory,
        $seoPost,
        string $domain
    ): void {
        $tripUrl = $this->formatUrl($domain, "/{$seoTrip}");
        $sitemap->add(
            Url::create($tripUrl)
                ->setPriority(0.8)
                ->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY)
        );

        $postUrl = $this->formatUrl($domain, "/{$seoPost}");
        $sitemap->add(
            Url::create($postUrl)
                ->setPriority(0.8)
                ->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY)
        );
    }

    private function addActivitiesToSitemap(Sitemap $sitemap, Agency $agency, $seoActivity, string $domain): void
    {
        $activities = TripActivity::where(['agency_id' => $agency->id, 'is_active' => true])->get(['slug']);

        foreach ($activities as $activity) {
            $url = $this->formatUrl($domain, "/{$seoActivity}/{$activity->slug}");
            $sitemap->add(
                Url::create($url)
                    ->setPriority(0.8)
                    ->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY)
            );
        }
    }

    private function addDestinationsToSitemap(Sitemap $sitemap, Agency $agency, $seoDestination, string $domain): void
    {
        $destinations = TripDestination::query()
            ->with("parentDestination")
            ->select("id", "slug", "parent_id")
            ->where(['agency_id' => $agency->id, 'is_active' => true])
            ->get();

        foreach ($destinations as $destination) {
            if ($destination->parentDestination) {
                $url = $this->formatUrl(
                    $domain,
                    "/{$seoDestination}/{$destination->parentDestination->slug}/{$destination->slug}"
                );
            } else {
                $url = $this->formatUrl($domain, "/{$seoDestination}/{$destination->slug}");
            }

            $sitemap->add(
                Url::create($url)
                    ->setPriority(0.8)
                    ->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY)
            );
        }
    }

    private function addPostCategoriesToSitemap(Sitemap $sitemap, Agency $agency, $seoCategory, string $domain): void
    {
        $postCategories = PostCategory::query()
            ->with("parentPostCategory")
            ->select("id", "slug", "parent_id")
            ->where(['agency_id' => $agency->id, 'status' => true])
            ->get();

        foreach ($postCategories as $postCategory) {
            if ($postCategory->parentPostCategory) {
                $url = $this->formatUrl(
                    $domain,
                    "/{$seoCategory}/{$postCategory->parentPostCategory->slug}/{$postCategory->slug}"
                );
            } else {
                $url = $this->formatUrl($domain, "/{$seoCategory}/{$postCategory->slug}");
            }
            $sitemap->add(
                Url::create($url)
                    ->setPriority(0.8)
                    ->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY)
            );
        }
    }

    private function addBlogPagesToSitemap(Sitemap $sitemap, Agency $agency, string $domain): void
    {
        $pages = BlogPage::query()
            ->with(['parent'])
            ->select("id", "slug", "parent_id")
            ->where(['agency_id' => $agency->id, 'status' => true, 'published' => true])
            ->get();

        foreach ($pages as $page) {
            if ($page->parent) {
                $url = $this->formatUrl($domain, "/{$page->parent->slug}/{$page->slug}");
            } else {
                $url = $this->formatUrl($domain, "/{$page->slug}");
            }
            $sitemap->add(
                Url::create($url)
                    ->setPriority(0.8)
                    ->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY)
            );
        }
    }

    private function addTripsToSitemap(Sitemap $sitemap, Agency $agency, $seoTrip, string $domain): void
    {
        $trips = Trip::where(['agency_id' => $agency->id, 'is_active' => true, 'is_published' => true])->get(['slug']);
        foreach ($trips as $trip) {
            $url = $this->formatUrl($domain, "/{$seoTrip}/{$trip->slug}");
            $sitemap->add(
                Url::create($url)
                    ->setPriority(0.8)
                    ->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY)
            );
        }
    }

    private function formatUrl(string $domain, string $path): string
    {
        return rtrim($domain . '/' . ltrim($path, '/'), '/') . '/';
    }

    private function shouldAddRouteToSitemap(string $uri, array $methods): bool
    {
        $excludedKeywords = [
            '{',
            'admin',
            'api',
            'user',
            'checkout',
            'payments',
            'password',
            'livewire',
            'dOWBouNcen',
            'system-logs',
            'sanctum',
            'sitemap',
            '_ignition',
            '_debugbar',
            'get-laravel-permission-to-vuejs',
            'robots',
            'generate-thumbnail',
            'generate-missing-thumbnail',
            'cron'
        ];

        if (!in_array('GET', $methods)) {
            return false;
        }

        foreach ($excludedKeywords as $keyword) {
            if (str_contains($uri, $keyword)) {
                return false;
            }
        }

        return true;
    }
}
