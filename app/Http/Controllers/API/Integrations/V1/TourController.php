<?php

namespace App\Http\Controllers\API\Integrations\V1;

use App\Models\Trip;
use App\Http\Resources\API\Integrations\V1\TourResource;

class TourController extends BaseApiController
{
    /**
     * Build the base query for fetching tours with all necessary relationships.
     *
     * @param  array  $withExtra
     * @return \Illuminate\Database\Eloquent\Builder
     */
    protected function tourQuery(array $withExtra = [])
    {
        $with = [
            'seoSetting',
            'seoSocialSetting.galleries',
            'faqs.faqable',
            'faqs.faq',
            'galleries',
            'map.galleries',
            'itineraries.infos.itineraryInfo' => function ($query) {
                $query->where('status', true);
            },
            'itineraries.galleries',
            'include_excludes',
            'prices' => function ($query) {
                $query->with([
                    'groupDiscounts',
                    'tripPackage:id,slug',
                    'TripPriceCategory:id,label,slug'
                ]);
            },
            'cutOfDetail',
            'destinations.parentDestination',
            'activities',
            'difficultyLevel',
            'defaultImage.image',
            'defaultPrice',
            'customBookingLink',
            'ratingReviews',
            'packages.tripPrices' => function ($query) {
                $query->join('trip_price_categories', 'trip_prices.trip_price_category_id', '=', 'trip_price_categories.id')
                    ->select('trip_prices.*')
                    ->orderBy('trip_price_categories.created_at')
                    ->with('TripPriceCategory');
            },
            'packages.galleries',
            'predefinedIncludes' => function ($query) {
                $query->orderBy('order');
            },
            'predefinedExcludes' => function ($query) {
                $query->orderBy('order');
            },
            'customCategory.customTourCategory:id,title,icon',
            'altitudeCharts.itinerary.infos.itineraryInfo' => function ($query) {
                $query->whereIn('slug', ['trek-distance', 'trek-duration'])->where('status', true);
            },
            'customTourTabs.tourTab:id,name',
        ];

        if (!empty($withExtra)) {
            $with = array_merge($with, $withExtra);
        }

        return Trip::with($with)
            ->where([
                ['is_published', true],
                ['is_active', true],
                ['agency_id', $this->agencyId()],
            ]) ->when(request()->filled('key'), function ($query) {
                $key = request()->get('key');
                $query->where('name', 'like', '%' . $key . '%');
            });
    }

    /**
     * List all tours for the agency.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function list()
    {
        if(!$this->hasAccessTo('tour.view_all')){
            return $this->errorResponse('You are not authorized to access this resource.', 403);
        }
        $perPage = request()->get('per_page', 15);
        $tours = $this->tourQuery()->paginate($perPage);

        return $this->successResponse([
            'items' => TourResource::collection($tours->items()),
            'pagination' => [
                'current_page' => $tours->currentPage(),
                'last_page' => $tours->lastPage(),
                'per_page' => $tours->perPage(),
                'total' => $tours->total(),
                'from' => $tours->firstItem(),
                'to' => $tours->lastItem(),
            ],
        ]);
    }

    /**
     * Show a single tour by slug.
     *
     * @param  string  $slug
     * @return \Illuminate\Http\JsonResponse
     */
    public function show($slug)
    {
        if(!$this->hasAccessTo('tour.view_one')){
            return $this->errorResponse('You are not authorized to access this resource.', 403);
        }
        $tour = $this->tourQuery()->where('slug', $slug)->first();
        if (!$tour) {
            return $this->errorResponse('Tour not found.', 404);
        }
        return $this->successResponse(new TourResource($tour));
    }
}
