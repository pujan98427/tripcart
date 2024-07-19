<?php

namespace App\Jobs;

use App\Models\Agency;
use App\Models\BlogPage;
use App\Models\Post;
use App\Models\PostCategory;
use App\Models\Seo;
use App\Models\Trip;
use App\Models\TripActivity;
use App\Models\TripDestination;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Route;
use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;

class GenerateSitemap implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function handle()
    {
        $agencies = Agency::select('id', 'domain')->get();

        foreach ($agencies as $agency) {
            $this->createSitemapDirectory($agency->domain);

            $sitemap = Sitemap::create();
            $routes = Route::getRoutes();

            $this->addStaticRoutesToSitemap($sitemap, $routes);
            $this->addDynamicRoutesToSitemap($sitemap, $agency);

            $sitemap->writeToFile(public_path("sitemap/{$agency->domain}/sitemap.xml"));
        }
    }

    private function createSitemapDirectory(string $domain): void
    {
        $directory = public_path("sitemap/{$domain}");

        if (!File::exists($directory)) {
            File::makeDirectory($directory, 0777, true, true);
        }
    }

    private function addStaticRoutesToSitemap(Sitemap $sitemap, $routes): void
    {
        foreach ($routes as $route) {
            $uri = $route->uri();
            $methods = $route->methods();

            if ($this->shouldAddRouteToSitemap($uri, $methods)) {
                $url = $this->formatUrl(url($uri));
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
            '{', 'admin', 'api', 'user', 'checkout', 'payments', 'password', 'livewire', 
            'sanctum', 'sitemap', '_ignition', '_debugbar'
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

    private function addDynamicRoutesToSitemap(Sitemap $sitemap, Agency $agency): void
    {
        $seo = Seo::where('agency_id', $agency->id)->first();

        $seoTrip = data_get($seo, 'trip');
        $seoDestination = data_get($seo, 'destination');
        $seoActivity = data_get($seo, 'activity');
        $seoCategory = data_get($seo, 'post_category');
        $seoPost = data_get($seo, 'post');

        $this->addPostsToSitemap($sitemap, $agency);
        $this->addUsersToSitemap($sitemap, $agency);
        $this->addSeoRoutesToSitemap($sitemap, $seoTrip, $seoDestination, $seoActivity, $seoCategory, $seoPost);
        $this->addActivitiesToSitemap($sitemap, $agency, $seoActivity);
        $this->addDestinationsToSitemap($sitemap, $agency, $seoDestination);
        $this->addPostCategoriesToSitemap($sitemap, $agency, $seoCategory);
        $this->addBlogPagesToSitemap($sitemap, $agency);
        $this->addTripsToSitemap($sitemap, $agency, $seoTrip);
    }

    private function addPostsToSitemap(Sitemap $sitemap, Agency $agency): void
    {
        $posts = Post::where('agency_id', $agency->id)->get(['slug']);

        foreach ($posts as $post) {
            $url = $this->formatUrl(url("/blog/{$post->slug}"));
            $sitemap->add(
                Url::create($url)
                    ->setPriority(0.8)
                    ->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY)
            );
        }
    }

    private function addUsersToSitemap(Sitemap $sitemap, Agency $agency): void
    {
        $users = User::where('agency_id', $agency->id)->get(['slug']);

        foreach ($users as $user) {
            $url = $this->formatUrl(url("/author/{$user->slug}"));
            $sitemap->add(
                Url::create($url)
                    ->setPriority(0.8)
                    ->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY)
            );
        }
    }

    private function addSeoRoutesToSitemap(Sitemap $sitemap, $seoTrip, $seoDestination, $seoActivity, $seoCategory, $seoPost): void
    {
        $tripUrl = $this->formatUrl(url("/{$seoTrip}"));
        $sitemap->add(
            Url::create($tripUrl)
                ->setPriority(0.8)
                ->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY)
        );

        $postUrl = $this->formatUrl(url("/{$seoPost}"));
        $sitemap->add(
            Url::create($postUrl)
                ->setPriority(0.8)
                ->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY)
        );
    }

    private function addActivitiesToSitemap(Sitemap $sitemap, Agency $agency, $seoActivity): void
    {
        $activities = TripActivity::where('agency_id', $agency->id)->get(['slug']);

        foreach ($activities as $activity) {
            $url = $this->formatUrl(url("/{$seoActivity}/{$activity->slug}"));
            $sitemap->add(
                Url::create($url)
                    ->setPriority(0.8)
                    ->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY)
            );
        }
    }

    private function addDestinationsToSitemap(Sitemap $sitemap, Agency $agency, $seoDestination): void
    {
        $destinations = TripDestination::where('agency_id', $agency->id)->get(['slug']);

        foreach ($destinations as $destination) {
            $url = $this->formatUrl(url("/{$seoDestination}/{$destination->slug}"));
            $sitemap->add(
                Url::create($url)
                    ->setPriority(0.8)
                    ->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY)
            );
        }
    }

    private function addPostCategoriesToSitemap(Sitemap $sitemap, Agency $agency, $seoCategory): void
    {
        $postCategories = PostCategory::where('agency_id', $agency->id)->get(['slug']);

        foreach ($postCategories as $postCategory) {
            $categoryUrl = $this->formatUrl(url("/category/{$postCategory->slug}"));
            $sitemap->add(
                Url::create($categoryUrl)
                    ->setPriority(0.8)
                    ->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY)
            );

            $seoCategoryUrl = $this->formatUrl(url("/{$seoCategory}/{$postCategory->slug}"));
            $sitemap->add(
                Url::create($seoCategoryUrl)
                    ->setPriority(0.8)
                    ->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY)
            );
        }
    }

    private function addBlogPagesToSitemap(Sitemap $sitemap, Agency $agency): void
    {
        $pages = BlogPage::where('agency_id', $agency->id)->get(['slug']);

        foreach ($pages as $page) {
            $url = $this->formatUrl(url("/{$page->slug}"));
            $sitemap->add(
                Url::create($url)
                    ->setPriority(0.8)
                    ->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY)
            );
        }
    }

    private function addTripsToSitemap(Sitemap $sitemap, Agency $agency, $seoTrip): void
    {
        $trips = Trip::where('agency_id', $agency->id)->where('is_active', true)->get(['slug']);

        foreach ($trips as $trip) {
            $url = $this->formatUrl(url("/{$seoTrip}/{$trip->slug}"));
            $sitemap->add(
                Url::create($url)
                    ->setPriority(0.8)
                    ->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY)
            );
        }
    }

    private function formatUrl(string $url): string
    {
        return rtrim($url, '/') . '/';
    }
}
