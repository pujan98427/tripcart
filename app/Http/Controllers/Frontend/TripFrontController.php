<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Resources\Frontend\TripResource;
use App\Models\Agency;
use App\Models\Trip;
use App\Models\UserTripInfo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class TripFrontController extends Controller
{
    public function tripDetail(Request $request, $domain, $trip_url, $slug)
    {
        $domain = $request->route('account');
        $agency = Agency::where('domain', $domain)->first();
        $seo = $agency->user->seo;
        if ($trip_url === $seo->trip) {
            $breadcrumbs = [
                ['url' => '#', 'label' => 'Home'],
                ['url' => '#', 'label' => 'Destination'],
                ['url' => '#', 'label' => 'Nepal'],
                ['url' => null, 'label' => 'Everest Base Camp Trek: See the Majestic Mt. Everest'],
            ];
            $navigations = [
                ['label' => 'Jan 2024', 'href' => '#jan2024', 'current' => false],
                ['label' => 'Feb 2024', 'href' => '#feb2024', 'current' => false],
                ['label' => 'Mar 2024', 'href' => '#mar2024', 'current' => false],
                ['label' => 'Apr 2024', 'href' => '#apr2024', 'current' => true],
                ['label' => 'May 2024', 'href' => '#may2024', 'current' => false],
                ['label' => 'Jun 2024', 'href' => '#jun2024', 'current' => false],
                ['label' => 'Jul 2024', 'href' => '#jul2024', 'current' => false],
            ];
            // if (Cache::has($slug)) {
            //     $trip = Cache::get($slug);
            //     //'breadcrumbs_enabled'
            //     // 'breadcrumbs'
            //     $pricing = [
            //         'starting_price' => $trip->starting_price,
            //         'discount_price' => $trip->discount_price,
            //     ];
            //     return view('frontend.trip_detail2', [
            //         'itineraries' => $trip->itineraries,
            //         'breadcrumbs' => $breadcrumbs,
            //         'tripTitle' => $trip->title,
            //         'tripInfos' => $savedInfos,
            //         'pricing' => $pricing,
            //         'includeExcludes' => $trip->includeExcludes,
            //         'map' => $trip->map,
            //         'faqs' => $trip->map,
            //         'navigations' => $navigations
            //     ]);
            // } elseif ($trip = Trip::whereSlug($slug)->first()) {
            $trip = Trip::whereSlug($slug)->first();
            $savedInfos = UserTripInfo::where('trip_id', $trip->id)->orderBy('order')->get()->map(function ($item) {
                return [
                    'name' => $item->title,
                    'name' => $item->infoable->name,
                    'placeholder' => $item->infoable->placeholder,
                    'type' => $item->infoable->type,
                    'icon' => $item->infoable->icon,
                    'value' => $item->value
                ];
            });
            // $trip = new TripResource($trip);
            $trip = (new TripResource($trip))->resolve();
            // Cache::put($trip->slug, $trip);
            return view('frontend.trip_detail2', [
                'itineraries' => $trip['itineraries'],
                'breadcrumbs' => $breadcrumbs,
                'tripTitle' => $trip['title'],
                'tripDescription' => $trip['description'],
                'tripInfos' => $savedInfos,
                'pricing' => $trip['pricing'],
                'includeExcludes' => $trip['includeExcludes'],
                'map' => $trip['map'],
                'faqs' => $trip['faqs'],
                'navigations' => $navigations
            ]);
            // } else {
            //     return 404;
            // }
        } else {
            return 404;
        }
    }

    public function tripDetailPageTest()
    {
        $tripTitle = "Everest Base Camp Trek: See the Majestic Mt. Everest - 7 Days";

        $itineraries = [
            ['id' => 1, 'title' => 'Itinerary title 1', 'description' => 'Itinerary description 1'],
            ['id' => 2, 'title' => 'Itinerary title 2', 'description' => 'Itinerary description 2'],
            ['id' => 3, 'title' => 'Itinerary title 3', 'description' => 'Itinerary description 3'],
        ];

        $breadcrumbs = [
            ['url' => '#', 'label' => 'Home'],
            ['url' => '#', 'label' => 'Destination'],
            ['url' => '#', 'label' => 'Nepal'],
            ['url' => null, 'label' => 'Everest Base Camp Trek: See the Majestic Mt. Everest'],
        ];

        $tripInfos = [
            ['name' => 'Bus, Airlines', 'type' => 'Transportation'],
            ['name' => 'Hotel California', 'type' => 'Accommodation'],
            ['name' => 'Tasty Food', 'type' => 'Food'],
        ];
        $description =  '{"time":1706168753054,"blocks":[{"id":"OsHxrwmRX8","type":"paragraph","data":{"text":"Travel is the movement of people between relatively distant geographical locations, and can involve travel by foot, bicycle, automobile, train, boat, bus, airplane, or other means, with or without luggage, and can be one way or round trip. Travel can also include relatively short stays between successive movements. Travel is the movement of people between relatively distant geographical locations, and can involve travel by foot, bicycle, automobile, train, boat, bus, airplane, or other means, with or without luggage, and can be one way or round trip. Travel can also include relatively short stays between successive movements."}},{"id":"anHKWvwkRI","type":"list","data":{"style":"ordered","items":["This is the test message","This is 2nd message"]}}],"version":"2.28.2"}';

        $pricing = [
            'starting_price' => 'US$3000',
            'discount_price' => 'US$2700',
        ];

        $includeExcludes = ['includes_title' => 'Includes', 'includes_list' => 'list 1', 'excludes_list' => 'list 1', 'excludes_title' => 'Excludes'];

        $map = [
            'title' => 'Map', 'map_type' => 'iframe',
            'iframe' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d56516.27776868292!2d85.28493323741353!3d27.709030241459683!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39eb198a307baabf%3A0xb5137c1bf18db1ea!2sKathmandu%2044600!5e0!3m2!1sen!2snp!4v1703742953319!5m2!1sen!2snp'
        ];

        $faqs = [
            ['title' => 'faq title 1', 'description' => 'faq description 1'],
            ['title' => 'faq title 2', 'description' => 'faq description 2'],
            ['title' => 'faq title 3', 'description' => 'faq description 3'],
        ];

        $navigations = [
            ['label' => 'Jan 2024', 'href' => '#jan2024', 'current' => false],
            ['label' => 'Feb 2024', 'href' => '#feb2024', 'current' => false],
            ['label' => 'Mar 2024', 'href' => '#mar2024', 'current' => false],
            ['label' => 'Apr 2024', 'href' => '#apr2024', 'current' => true],
            ['label' => 'May 2024', 'href' => '#may2024', 'current' => false],
            ['label' => 'Jun 2024', 'href' => '#jun2024', 'current' => false],
            ['label' => 'Jul 2024', 'href' => '#jul2024', 'current' => false],
        ];

        return view('frontend.trip_detail2', [
            'itineraries' => $itineraries,
            'breadcrumbs' => $breadcrumbs,
            'tripTitle' => $tripTitle,
            'tripDescription' => $description,
            'tripInfos' => $tripInfos,
            'pricing' => $pricing,
            'includeExcludes' => $includeExcludes,
            'map' => $map,
            'faqs' => $faqs,
            'navigations' => $navigations,
        ]);
    }

    public function search()
    {
        return view('frontend.trip_search');
    }
}
