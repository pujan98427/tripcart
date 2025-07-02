<?php

namespace App\Jobs;

use App\Models\Agency;
use App\Models\BlogPage;
use App\Models\ConsoleEventStatus;
use App\Models\Post;
use App\Models\PostCategory;
use App\Models\Seo;
use App\Models\Trip;
use App\Models\TripActivity;
use App\Models\TripDestination;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;
use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;

class GenerateSitemap implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public ?int $agencyId = null)
    {
        // $this->onQueue('sitemap');
    }

    public function handle()
    {
        // If agency ID is provided, process only that agency.
        if ($this->agencyId) {
            $agency = Agency::find($this->agencyId);
            if ($agency) {
                $this->processAgencySitemap($agency);
            }
            return;
        }

        // Initialize the starting point for the ID of the agencies to process.
        $lastProcessedAgencyId = $this->getLastProcessedAgencyId();

        // Fetch the agencies in batches (2 at a time) from the last processed ID.
        $agencies = $this->getAgenciesToProcess($lastProcessedAgencyId);

        // If no agencies are found, exit early.
        if ($agencies->isEmpty()) {
            return;
        }

        // Process each agency to generate its sitemap.
        foreach ($agencies as $agency) {
            $this->processAgencySitemap($agency);
        }

        // Update the ConsoleEventStatus with the ID of the last processed agency.
        $this->updateConsoleEventStatus($agencies->max('id'));
    }

    /**
     * Get the ID of the last processed agency.
     *
     * @return int
     */
    private function getLastProcessedAgencyId(): int
    {
        // Get the maximum agency ID recorded in the ConsoleEventStatus for today's event.
        $eventStatus = ConsoleEventStatus::where([
            'event_flag' => 'generate_sitemap',
            'event_date' => Carbon::now()->format('Y-m-d')
        ])->first();
        if (!$eventStatus) {
            $eventStatus = ConsoleEventStatus::where([
                'event_flag' => 'generate_sitemap',
                'event_date' => Carbon::now()->subDay()->format('Y-m-d')
            ])->first();
        }
        // If event exists, check if the ID should be reset.
        if ($eventStatus) {
            return $eventStatus->event_max_id === Agency::max('id') ? 0 : $eventStatus->event_max_id;
        }
        return 0; // Default to the beginning if no event record is found.
    }

    /**
     * Get agencies to process, based on the last processed agency ID.
     *
     * @param int $lastProcessedAgencyId
     * @return \Illuminate\Database\Eloquent\Collection
     */
    private function getAgenciesToProcess(int $lastProcessedAgencyId)
    {
        // Fetch agencies starting from the last processed ID, in batches of 5.
        return Agency::select('id', 'domain', 'has_custom_domain', 'custom_domain')
            ->where('id', '>=', $lastProcessedAgencyId)
            ->limit(2)
            ->get();
    }

    /**
     * Process each agency to generate its sitemap.
     *
     * @param \App\Models\Agency $agency
     * @return void
     */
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

    /**
     * Update the ConsoleEventStatus with the maximum agency ID processed.
     *
     * @param int $maxAgencyId
     * @return void
     */
    private function updateConsoleEventStatus(int $maxAgencyId)
    {
        ConsoleEventStatus::updateOrCreate(
            ['event_flag' => 'generate_sitemap', 'event_date' => Carbon::now()->format('Y-m-d')],
            ['event_max_id' => $maxAgencyId]
        );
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
            'system-logs',
            'sanctum',
            'sitemap',
            '_ignition',
            '_debugbar',
            'get-laravel-permission-to-vuejs',
            'robots',
            'generate-thumbnail',
            'generate-missing-thumbnail',
            'cron',
            'webhook',
            'stripe',
            'horizon',
            'test'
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
        $this->addAuthorToSitemap($sitemap, $agency, $domain);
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

    private function addAuthorToSitemap(Sitemap $sitemap, Agency $agency, string $domain): void
    {
        $users = User::where(['agency_id' => $agency->id, 'is_active' => true])->whereHas('posts', function ($query) {
            $query->where('published', true);
        })->get(['slug']);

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
}
