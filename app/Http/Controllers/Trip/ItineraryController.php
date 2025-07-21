<?php

namespace App\Http\Controllers\Trip;

use App\Http\Controllers\Controller;
use App\Http\Requests\Trip\ItineraryRequest;
use App\Http\Resources\Trip\TripItineraryResource;
use App\Models\Feature;
use App\Models\Tour\ItineraryInfo;
use App\Models\Tour\TourAltitudeChart;
use App\Models\Trip;
use App\Models\TripItinerary;
use App\Models\TripMeal;
use App\Models\Widget\AltitudeChartConfig;
use App\Response\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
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
            if (!$trip) {
                return ApiResponse::error([], 'Tour not found');
            }

            $validated = $request->validated();

            $trip->update([
                'itinerary_title' => $request->itinerary_title,
                'altitude_chart_desc' => $request->altitude_chart_desc,
                'is_published' => $request->has('is_published') ? booleanValToNum($request->is_published) : $trip->is_published,
            ]);

            $validatedData = $validated['itineraries'] ?? [];

            // Get existing itinerary IDs for this trip
            $existingItineraryIds = TripItinerary::where('trip_id', $trip->id)->pluck('id')->toArray();

            // Get itinerary IDs from the request (excluding null/empty IDs for new itineraries)
            $sentItineraryIds = collect($validatedData)
                ->pluck('id')
                ->filter()
                ->toArray();

            // Delete itineraries that exist but weren't sent in the request
            $itinerariesToDelete = array_diff($existingItineraryIds, $sentItineraryIds);
            if (!empty($itinerariesToDelete)) {
                TripItinerary::whereIn('id', $itinerariesToDelete)->delete();
                TourAltitudeChart::whereIn('trip_itinerary_id', $itinerariesToDelete)->delete();
            }

            foreach ($validatedData as $data) {
                $data['trip_id'] = $trip->id;
                $data['slug'] = Str::slugify(TripItinerary::class, $data['title']);
                if (gettype($data['description']) == 'array') {
                    $data['description'] = json_encode($data['description']);
                }

                $tripItinerary = TripItinerary::updateOrCreate(
                    ['id' => $data['id'] ?? null],
                    $data
                );

                $data['meals'] = array_unique($data['meals']);
                $tripItinerary->meals()->sync($data['meals']);
                if (!empty($data['info'])) {
                    $syncData = collect($data['info'])
                        ->filter(fn($info) => !empty($info['value']))
                        ->mapWithKeys(function ($info) {
                            return [$info['itinerary_info_id'] => ['value' => $info['value'], 'agency_id' => userAgency('id')]];
                        })
                        ->toArray();

                    $tripItinerary->itineraryInfos()->sync($syncData);
                } else {
                    $tripItinerary->itineraryInfos()->sync([]);
                }

                if (!empty($data['altitude_chart']) && $data['altitude_chart']['locations']) {
                    $altitudeChartConfig = AltitudeChartConfig::select('is_enabled', 'altitude_unit', 'theme_color')->where('agency_id', userAgency('id'))->first();
                    $altitudeChartLocations = collect($data['altitude_chart']['locations'])->map(function ($location) use ($altitudeChartConfig) {
                        return [
                            'name' => $location['name'] ?? '',
                            'altitude' => $location['altitude'] ?? '',
                            'altitude_unit' => $location['altitude_unit'] ?? $altitudeChartConfig->altitude_unit ?? '',
                        ];
                    })->toArray();

                    TourAltitudeChart::updateOrCreate(
                        ['trip_itinerary_id' => $tripItinerary->id],
                        [
                            'locations' => $altitudeChartLocations,
                            'agency_id' => userAgency('id'),
                            'trip_id' => $trip->id
                        ]
                    );
                }

                $selectedImageIds = array_map(function ($image) {
                    return $image['id'];
                }, $data['selectedImages'] ?? []);

                if (!empty($selectedImageIds)) {
                    $tripItinerary->galleries()->sync($selectedImageIds);
                }
            }
            DB::commit();
        } catch (\Exception $e) {
            Log::info($e->getMessage());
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
}
