<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Resources\Frontend\TripResource;
use App\Http\Resources\PageSeoSetting\PageSeoSettingResource;
use App\Http\Resources\PageSocialSettingResource\FrontPageSocialSeoSettingResource;
use App\Models\Agency;
use App\Models\BlogPage;
use App\Models\CustomTripInfo;
use App\Models\Seo;
use App\Models\Trip;
use App\Models\UserTripInfo;
use App\Traits\AgencyHomePage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class TripFrontController extends Controller
{
    use AgencyHomePage;

    public function tripDetail(Request $request, $domain, $trip_url, $slug)
    {
        if (BlogPage::whereSlug($slug)->first()){
            return redirect()->action([PageController::class, "show"], ["slug" => $slug, "account" => $domain]);
//            return redirect()->route("trip_and_blog.show", ["slug" => $slug, "trip" => $trip_url, "account" => $domain]);
        }

        $domain = $request->route('account');

        $agency = Agency::with([
            'defaultOfManyMenu' => fn ($q) => $q->with([
                'menus' => fn ($q) => $q->with('submenus.submenus')->whereNull('parent_id')
            ])
        ])->where('domain', $domain)->first();

        $seo = $agency->user->seo;
        $currency = $agency->currency;
        $url = env('HOSTING_DOMAIN_URL');
        if ($trip_url === $seo->trip) {
            $trip = Trip::whereSlug($slug)->first();
            if ($trip) {
                $seoData = $trip->seoSetting;
                $seoFbData = $trip->seoSocialSetting()->whereType('facebook')->first();
                $seoTwitterData = $trip->seoSocialSetting()->whereType('twitter')->first();
                $seoData = $seoData ? (new PageSeoSettingResource($seoData))->resolve() : null;
                $seoFbData = $seoFbData ? (new FrontPageSocialSeoSettingResource($seoFbData))->resolve() : null;
                $seoTwitterData = $seoTwitterData ? (new FrontPageSocialSeoSettingResource($seoTwitterData))->resolve() : null;
                $breadcrumb_settings = ['enabled' => $seo->is_breadcrumb_enabled, 'separator' => $seo->breadcrumb_separator];
                $home_page_url = $this->useAgencyHomePage('', $agency);
                $decodedDescription = null;
                if ($trip->description !== "" && $trip->description !== '""' && $trip->description !== null && $trip->description !== 'null' && count(json_decode($trip->description)->blocks) > 0) {
                    $decodedDescription = json_decode($trip->description)->blocks[0]->data->text;
                }
                $breadcrumbs = [
                    [
                        'url' => $home_page_url,
                        'label' => $seo->homepage_label ?: 'Home'
                    ],
                    [
                        'url' => $home_page_url . '/' . $seo->trip . '/' ?? 'trip',
                        'label' => 'Tour'
                    ],
                    [
                        'url' => null,
                        'label' => "$trip->name"
                    ]
                ];

                $savedInfos = UserTripInfo::where('trip_id', $trip->id)->orderBy('order')->get()->map(function ($item) use ($trip, $seo, $home_page_url) {
                    return [
                        'name' => $item->infoable->name,
                        'placeholder' => $item->infoable->placeholder,
                        'type' => $item->infoable->type,
                        'tooltip' => $item->infoable->name == 'Difficulty' ? ($trip->difficultyLevel ? $trip->difficultyLevel->description : null) : null,
                        'icon' => $item->infoable->name == 'Difficulty' ? ($trip->difficultyLevel ? $trip->difficultyLevel->icon : null) : $item->infoable->icon,
                        'value' => $item->value ?: $this->getTripInfo($item->infoable->name, $trip),
                        'link' => $this->getTripInfoLink($item->infoable->name, $trip, $seo->destination, $seo->activity, $home_page_url),
                    ];
                });
                if (count($savedInfos) < 1) {
                    $savedInfos = CustomTripInfo::where('user_id', $trip->user_id)->whereStatus(true)->orderBy('order')->get()->map(function ($item) use ($trip, $seo, $home_page_url) {
                        return [
                            'name' => $item->name,
                            'placeholder' => $item->placeholder,
                            'type' => $item->type,
                            'tooltip' => $item->name == 'Difficulty' ? ($trip->difficultyLevel ? $trip->difficultyLevel->description : null) : null,
                            'icon' => $item->name == 'Difficulty' ? ($trip->difficultyLevel ? $trip->difficultyLevel->icon : null) : $item->icon,
                            'value' => $item->value ?: $this->getTripInfo($item->name, $trip),
                            'link' => $this->getTripInfoLink($item->name, $trip, $seo->destination, $seo->activity, $home_page_url),
                        ];
                    });
                }
                $trip = (new TripResource($trip))->resolve();
                // Cache::put($trip->slug, $trip);
                return view('frontend.trip_detail2', [
                    'itineraries' => $trip['itineraries'],
                    'decodedtripDescription' => $decodedDescription,
                    'breadcrumbs' => $breadcrumbs,
                    'breadcrumb_settings' => $breadcrumb_settings,
                    'tripTitle' => $trip['title'],
                    'itinerary_title' => $trip['itinerary_title'],
                    'tripDescription' => $trip['description'],
                    'tripInfos' => $savedInfos,
                    'pricing' => $trip['pricing'],
                    'galleries' => $trip['galleries'],
                    'slide_galleries' => $trip['slide_galleries'],
                    'includeExcludes' => $trip['includeExcludes'],
                    'map' => $trip['map'],
                    'faq_section_title' => $trip['faq_section_title'],
                    'faqs' => $trip['faqs'],
                    'other_info' => $trip['other_info'],
                    'dates' => $trip['dates'],
                    'currency' => $currency,
                    'navigations' => $agency->navigationMenuProvider(),
                    'seoData' => $seoData,
                    'seoFacebook' => $seoFbData,
                    'seoTwitter' => $seoTwitterData
                ]);
            } else {
                abort(404);
            }
            // } else {
            //     abort(404);
            // }
        } else {
            abort(404);
        }
    }

    public function customDomainTripDetail(Request $request, $trip_url, $slug)
    {
        $url = request()->getHttpHost();
        $agency = Agency::where('custom_domain',"https://$url")->first();
        $domain = $agency->domain;

        $agency = Agency::with([
            'defaultOfManyMenu' => fn ($q) => $q->with([
                'menus' => fn ($q) => $q->with('submenus.submenus')->whereNull('parent_id')
            ])
        ])->where('domain', $domain)->first();

        $seo = $agency->user->seo;
        $currency = $agency->currency;
        $url = env('HOSTING_DOMAIN_URL');
        if ($trip_url === $seo->trip) {
            $trip = Trip::whereSlug($slug)->first();
            if ($trip) {
                $seoData = $trip->seoSetting;
                $seoFbData = $trip->seoSocialSetting()->whereType('facebook')->first();
                $seoTwitterData = $trip->seoSocialSetting()->whereType('twitter')->first();
                $seoData = $seoData ? (new PageSeoSettingResource($seoData))->resolve() : null;
                $seoFbData = $seoFbData ? (new FrontPageSocialSeoSettingResource($seoFbData))->resolve() : null;
                $seoTwitterData = $seoTwitterData ? (new FrontPageSocialSeoSettingResource($seoTwitterData))->resolve() : null;
                $breadcrumb_settings = ['enabled' => $seo->is_breadcrumb_enabled, 'separator' => $seo->breadcrumb_separator];
                $home_page_url = $this->useAgencyHomePage('', $agency);
                $decodedDescription = null;
                if ($trip->description !== "" && $trip->description !== '""' && $trip->description !== null && $trip->description !== 'null' && count(json_decode($trip->description)->blocks) > 0) {
                    $decodedDescription = json_decode($trip->description)->blocks[0]->data->text;
                }
                $breadcrumbs = [
                    [
                        'url' => $home_page_url,
                        'label' => $seo->homepage_label ?: 'Home'
                    ],
                    [
                        'url' => $home_page_url . '/' . $seo->trip . '/' ?? 'trip',
                        'label' => 'Tour'
                    ],
                    [
                        'url' => null,
                        'label' => "$trip->name"
                    ]
                ];

                $savedInfos = UserTripInfo::where('trip_id', $trip->id)->orderBy('order')->get()->map(function ($item) use ($trip, $seo, $home_page_url) {
                    return [
                        'name' => $item->infoable->name,
                        'placeholder' => $item->infoable->placeholder,
                        'type' => $item->infoable->type,
                        'tooltip' => $item->infoable->name == 'Difficulty' ? ($trip->difficultyLevel ? $trip->difficultyLevel->description : null) : null,
                        'icon' => $item->infoable->name == 'Difficulty' ? ($trip->difficultyLevel ? $trip->difficultyLevel->icon : null) : $item->infoable->icon,
                        'value' => $item->value ?: $this->getTripInfo($item->infoable->name, $trip),
                        'link' => $this->getTripInfoLink($item->infoable->name, $trip, $seo->destination, $seo->activity, $home_page_url),
                    ];
                });
                if (count($savedInfos) < 1) {
                    $savedInfos = CustomTripInfo::where('user_id', $trip->user_id)->whereStatus(true)->orderBy('order')->get()->map(function ($item) use ($trip, $seo, $home_page_url) {
                        return [
                            'name' => $item->name,
                            'placeholder' => $item->placeholder,
                            'type' => $item->type,
                            'tooltip' => $item->name == 'Difficulty' ? ($trip->difficultyLevel ? $trip->difficultyLevel->description : null) : null,
                            'icon' => $item->name == 'Difficulty' ? ($trip->difficultyLevel ? $trip->difficultyLevel->icon : null) : $item->icon,
                            'value' => $item->value ?: $this->getTripInfo($item->name, $trip),
                            'link' => $this->getTripInfoLink($item->name, $trip, $seo->destination, $seo->activity, $home_page_url),
                        ];
                    });
                }
                $trip = (new TripResource($trip))->resolve();
                // Cache::put($trip->slug, $trip);
                return view('frontend.trip_detail2', [
                    'itineraries' => $trip['itineraries'],
                    'decodedtripDescription' => $decodedDescription,
                    'breadcrumbs' => $breadcrumbs,
                    'breadcrumb_settings' => $breadcrumb_settings,
                    'tripTitle' => $trip['title'],
                    'itinerary_title' => $trip['itinerary_title'],
                    'tripDescription' => $trip['description'],
                    'tripInfos' => $savedInfos,
                    'pricing' => $trip['pricing'],
                    'galleries' => $trip['galleries'],
                    'slide_galleries' => $trip['slide_galleries'],
                    'includeExcludes' => $trip['includeExcludes'],
                    'map' => $trip['map'],
                    'faq_section_title' => $trip['faq_section_title'],
                    'faqs' => $trip['faqs'],
                    'other_info' => $trip['other_info'],
                    'dates' => $trip['dates'],
                    'currency' => $currency,
                    'navigations' => $agency->navigationMenuProvider(),
                    'seoData' => $seoData,
                    'seoFacebook' => $seoFbData,
                    'seoTwitter' => $seoTwitterData
                ]);
            } else {
                abort(404);
            }
            // } else {
            //     abort(404);
            // }
        } else {
            abort(404);
        }
    }

    public function apiTest()
    {
        $trip = Trip::query()
            ->whereSlug('trip-to-ebc')
            ->whereIsActive(1)
            ->whereInitialFactory(0)
            ->first();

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

        return new TripResource($trip);
    }

    public function search()
    {
        return view('frontend.trip_search');
    }

    private function getTripInfo($type, $trip)
    {
        switch ($type) {
            case 'Duration':
                return $trip->duration_value_day . ' ' . $trip->duration_type . ($trip->duration_value_day > 1 ? 's' : '');
                break;
            case 'Age Range':
                return $trip->age_range;
                break;
            case 'Destination':
                return $trip->destinations->pluck('name')->toArray();
                break;
            case 'Activities':
                return $trip->activities->pluck('name')->toArray();
                break;
            case 'Difficulty':
                return $trip->difficultyLevel ? $trip->difficultyLevel->title : null;
                break;
            case 'Group Size':
                return count($trip->prices) ? [$trip->prices->first()->min_pax, $trip->prices->first()->max_pax ?: 'Unlimited'] : null;
                break;
            default:
                return null;
                break;
        }
    }

    private function getTripInfoLink($type, $trip, $destination_slug, $activity_slug, $home_page_url)
    {
        switch ($type) {
            case 'Destination':
                return $trip->destinations->map(function ($destination) use ($destination_slug, $home_page_url) {
                    return $home_page_url . '/' . $destination_slug . '/' . $destination->slug . '/';
                });
                break;
            case 'Activities':
                return $trip->activities->map(function ($activity) use ($activity_slug, $home_page_url) {
                    return $home_page_url . '/' . $activity_slug . '/' . $activity->slug . '/';
                });
                break;
            default:
                return '#';
                break;
        }
    }
}
