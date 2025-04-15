<?php

namespace App\Http\Controllers\Trip;

use App\Http\Controllers\Controller;
use App\Http\Requests\Trip\AltitudeChartDescRequest;
use App\Http\Requests\Trip\ItineraryRequest;
use App\Http\Requests\Trip\ItineraryTitleRequest;
use App\Http\Resources\Trip\TripItineraryResource;
use App\Models\Feature;
use App\Models\Galleryable;
use App\Models\Tour\ItineraryInfo;
use App\Models\Trip;
use App\Models\TripItinerary;
use App\Models\TripMeal;
use App\Models\Widget\AltitudeChartConfig;
use App\Response\ApiResponse;
use App\Services\GalleryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class ItineraryController extends Controller
{
    public function index(): JsonResponse
    {
        return ApiResponse::success([
            'itineraries' => TripItinerary::query()
                ->select(['id', 'title', 'slug', 'day', 'meals', 'duration', 'accommodation', 'description'])
                ->whereTripId(request('trip_id'))
                ->latest()
                ->get()
        ], 'Fetched successfully');
    }

    public function store(string $tripSlug, ItineraryRequest $request): JsonResponse
    {
        DB::beginTransaction();
        try {
            $trip = Trip::whereSlug($tripSlug)->where('agency_id', userAgency('id'))->first();
            // $trip->itineraries()->delete();
            if (!$trip) {
                ApiResponse::error([], 'Tour not found');
            }
            updatePublishedOn($request->has('published_on') ? $request->published_on : '', $trip->id);

            if ($trip->itineraries()->count() > 0) {
                $trip->itineraries()->get()->each(function ($tripItinerary) {
                    Galleryable::where([
                        ['galleryable_type', TripItinerary::class],
                        ['galleryable_id', $tripItinerary->id],
                    ])->delete();
                    $tripItinerary->delete();
                });
            }

            $validatedData = $request->validated()['itineraries'];

            foreach ($validatedData as $data) {
                $data['trip_id'] = $trip->id;
                $data['slug'] = Str::slugify(TripItinerary::class, $data['title']);
                if (gettype($data['description']) == 'array') {
                    $data['description'] = json_encode($data['description']);
                }
                // $tripItinerary = TripItinerary::create($data);
                $tripItinerary = TripItinerary::updateOrCreate(
                    ['id' => $data['id'] ?? null],
                    $data
                );
                $data['meals'] = array_unique($data['meals']);
                $tripItinerary->meals()->detach();
                $tripItinerary->meals()->sync($data['meals']);
                $tripItinerary->info()->delete();
                if (isset($data['info']) && !empty($data['info']) && $data['info'] != null) {
                    collect($data['info'])
                        ->filter(fn($info) => !empty($info['value']) && $info['value'] != null)
                        ->each(function ($info) use ($tripItinerary) {
                            $tripItinerary->info()->create($info + [
                                'agency_id' => userAgency('id'),
                                'trip_itinerary_id' => $tripItinerary->id
                            ]);
                        });
                }
                $tripItinerary->altitudeChart()->delete();
                if (isset($data['altitude_chart']) && !empty($data['altitude_chart']) && $data['altitude_chart'] != null && $data['altitude_chart']['locations']) {
                    $altitudeChartConfig = AltitudeChartConfig::select('is_enabled', 'altitude_unit', 'theme_color')->where('agency_id', userAgency('id'))->first();
                    $altitudeChartLocations = collect($data['altitude_chart']['locations'])->map(function ($location) use ($altitudeChartConfig) {
                        return [
                            'name' => $location['name'] ?? '',
                            'altitude' => $location['altitude'] ?? '',
                            'altitude_unit' => $location['altitude_unit'] ?? $altitudeChartConfig->altitude_unit ?? '',
                        ];
                    })->toArray();
                    $tripItinerary->altitudeChart()->create([
                        'agency_id' => userAgency('id'),
                        'trip_id' => $trip->id,
                        'locations' => $altitudeChartLocations
                    ]);
                }
                $selectedImageIds = array_map(function ($image) {
                    return $image['id'];
                }, $data['selectedImages'] ?? []);

                if (!empty($selectedImageIds)) {
                    foreach ($selectedImageIds as $imageId) {
                        GalleryService::updateOrCreateGalleryAssociations(['gallery_id' => $imageId, 'galleryable_id' => $tripItinerary->id, 'galleryable_type' => TripItinerary::class]);
                    }
                }
            }
            DB::commit();
        } catch (\Exception $e) {

            \Log::info($e->getMessage());
            DB::rollBack();

            return ApiResponse::error([], $e->getMessage(), Response::HTTP_INTERNAL_SERVER_ERROR);
        }

        return ApiResponse::created('Created successfully');
    }

    public function update(ItineraryRequest $request, TripItinerary $itinerary): JsonResponse
    {
        $validated = $request->validated();

        if ($itinerary->title !== $validated['title']) {
            $validated['slug'] = Str::slugify(TripItinerary::class, $validated['title']);
        }

        $itinerary->update($validated);

        return ApiResponse::created('Updated successfully', Response::HTTP_OK);
    }

    public function destroy(TripItinerary $itinerary): JsonResponse
    {
        $itinerary->delete();

        return ApiResponse::noContent();
    }

    public function getMealList(): JsonResponse
    {
        return ApiResponse::success([
            'meals' => TripMeal::query()->select(['id', 'name'])->orderBy('created_at', 'asc')->get()
        ]);
    }

    public function updateItineraryTitle(string $tripSlug, ItineraryTitleRequest $request): JsonResponse
    {
        $trip = Trip::whereSlug($tripSlug)->where('agency_id', userAgency('id'))->first();

        if (!$trip) {
            ApiResponse::error([], 'Tour not found');
        }

        $trip->update(['itinerary_title' => $request->itinerary_title, 'is_published' => booleanValToNum($request->is_published)]);
        return ApiResponse::created('Updated successfully', Response::HTTP_OK);
    }

    public function getTripItineraries(string $tripSlug): JsonResponse
    {
        $trip = Trip::with(['itineraries.altitudeChart', 'itineraries.info.itineraryInfo'])->whereSlug($tripSlug)->where('agency_id', userAgency('id'))->first();
        $altitudeChartConfig = AltitudeChartConfig::select('is_enabled', 'altitude_unit', 'theme_color')->where('agency_id', userAgency('id'))->first();
        $itineraryInfos = ItineraryInfo::where(['agency_id' => userAgency('id'), 'status' => true])->get();
        $isItineraryInfoEnabled = Feature::select('is_itinerary_info_enabled as is_enabled')->where('agency_id', userAgency('id'))->first();
        $itineraryInfo = $itineraryInfos->map(function ($info) {
            return [
                'itinerary_info_id' => $info->id,
                'name' => $info->name,
                'icon' => $info->icon,
                'value' => ''
            ];
        });
        return ApiResponse::success([
            'trip_itineraries' => TripItineraryResource::collection($trip->itineraries),
            'altitude_chart_config' => $altitudeChartConfig,
            'itinerary_infos' => $itineraryInfo,
            'is_itinerary_info_enabled' => $isItineraryInfoEnabled->is_enabled ?? false
        ]);
    }

    public function updateAltitudeChartDescription(string $tripSlug, AltitudeChartDescRequest $request): JsonResponse
    {
        $trip = Trip::whereSlug($tripSlug)
            ->where('agency_id', userAgency('id'))
            ->first();

        if (!$trip) {
            return ApiResponse::error([], 'Tour not found');
        }

        $trip->update(['altitude_chart_desc' => $request->altitude_chart_desc, 'is_published' => booleanValToNum($request->is_published)]);
        return ApiResponse::created('Updated successfully', Response::HTTP_OK);
    }
}
