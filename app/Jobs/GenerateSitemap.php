<?php

namespace App\Jobs;

use App\Models\Agency;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Route;
use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;
use App\Models\BlogPage;
use App\Models\Post;
use App\Models\PostCategory;
use App\Models\Seo;
use App\Models\Trip;
use App\Models\TripActivity;
use App\Models\TripDestination;
use App\Models\User;

class GenerateSitemap implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function handle()
    {
        $agencies = Agency::select('id', 'domain')->get();

        foreach ($agencies as $agency) {
            $directory = public_path("sitemap/{$agency->domain}");
            if (!File::exists($directory)) {
                File::makeDirectory($directory, 0777, true, true);
            }

            // Create sitemap for this agency
            $sitemap = Sitemap::create();
            $routes = Route::getRoutes();

            foreach ($routes as $route) {
                $uri = $route->uri();
                $methods = $route->methods();

                if (
                    in_array('GET', $methods) &&
                    strpos($uri, '{') === false &&
                    strpos($uri, 'admin') === false &&
                    strpos($uri, 'api') === false &&
                    strpos($uri, 'user') === false &&
                    strpos($uri, 'checkout') === false &&
                    strpos($uri, 'payments') === false &&
                    strpos($uri, 'password') === false &&
                    strpos($uri, 'livewire') === false &&
                    strpos($uri, 'sanctum') === false &&
                    strpos($uri, 'sitemap') === false &&
                    strpos($uri, '_ignition') === false &&
                    strpos($uri, '_debugbar') === false
                ) {
                    $sitemap->add(
                        Url::create(url($uri))
                            ->setPriority(0.8)
                            ->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY)
                    );
                }
            }

            // Add dynamic routes based on your script
            $posts = Post::where('agency_id', $agency->id)->get(['slug']);
            foreach ($posts as $post) {
                $sitemap->add(
                    Url::create(url("/blog/$post->slug"))
                        ->setPriority(0.8)
                        ->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY)
                );
            }

            $users = User::where('agency_id', $agency->id)->get(['slug']);
            foreach ($users as $user) {
                $sitemap->add(
                    Url::create(url("/author/$user->slug"))
                        ->setPriority(0.8)
                        ->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY)
                );
            }

            $seo = Seo::where('agency_id', $agency->id)->first();
            $seoTrip = data_get($seo, 'trip');
            $seoDestination = data_get($seo, 'destination');
            $seoActivity = data_get($seo, 'activity');
            $seoCategory = data_get($seo, 'post_category');
            $seoPost = data_get($seo, 'post');

            $sitemap->add(
                Url::create(url("/$seoTrip"))
                    ->setPriority(0.8)
                    ->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY)
            );

            $activities = TripActivity::where('agency_id', $agency->id)->get(['slug']);
            foreach ($activities as $activity) {
                $sitemap->add(
                    Url::create(url("/$seoActivity/$activity->slug"))
                        ->setPriority(0.8)
                        ->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY)
                );
            }

            $destinations = TripDestination::where('agency_id', $agency->id)->get(['slug']);
            foreach ($destinations as $destination) {
                $sitemap->add(
                    Url::create(url("/$seoDestination/$destination->slug"))
                        ->setPriority(0.8)
                        ->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY)
                );
            }

            $postCategories = PostCategory::where('agency_id', $agency->id)->get(['slug']);
            foreach ($postCategories as $postCategory) {
                $sitemap->add(
                    Url::create(url("/category/$postCategory->slug"))
                        ->setPriority(0.8)
                        ->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY)
                );
                $sitemap->add(
                    Url::create(url("/$seoCategory/$postCategory->slug"))
                        ->setPriority(0.8)
                        ->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY)
                );
            }

            $sitemap->add(
                Url::create(url("/$seoPost"))
                    ->setPriority(0.8)
                    ->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY)
            );

            $pages = BlogPage::where('agency_id', $agency->id)->get(['slug']);
            foreach ($pages as $page) {
                $sitemap->add(
                    Url::create(url("/$page->slug"))
                        ->setPriority(0.8)
                        ->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY)
                );
            }

            $trips = Trip::where('agency_id', $agency->id)->where('is_active', true)->get(['slug']);
            foreach ($trips as $trip) {
                $sitemap->add(
                    Url::create(url("/$seoTrip/$trip->slug"))
                        ->setPriority(0.8)
                        ->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY)
                );
            }

            // Write sitemap to file
            $sitemap->writeToFile(public_path("sitemap/{$agency->domain}/sitemap.xml"));
        }
    }
}
