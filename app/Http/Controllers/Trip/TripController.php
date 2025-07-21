<?php

namespace App\Http\Controllers\Trip;

use App\CacheService\TripCacheService;
use App\Enums\DepositType;
use App\Enums\DurationType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Trip\TripRequest;
use App\Http\Requests\Trip\TripRoomRequest;
use App\Http\Resources\Trip\TripPageBuilderResource;
use App\Http\Resources\Trip\TripResource;
use App\Http\Resources\Trip\TripRoomSettingResource;
use App\Http\Resources\Trip\TripSingleResource;
use App\Models\CustomTourTab;
use App\Models\AgencyNavigation;
use App\Models\AgencyNavigationMenu;
use App\Models\CustomTourSubCategory;
use App\Models\DifficultyLevel;
use App\Models\ExtraService;
use App\Models\Gallery;
use App\Models\Galleryable;
use App\Models\TourTabs;
use App\Models\Trip;
use App\Models\TripActivity;
use App\Models\TripDestination;
use App\Models\TripDestinationTrip;
use App\Models\TripExtraService;
use App\Models\TripRoomSetting;
use App\Repositories\TripRepository;
use App\Response\ApiResponse;
use App\Services\BrevoService;
use App\Services\Feature\BulkImportRedirectionService;
use App\Services\Form\CustomFormService;
use App\Services\GalleryService;
use App\Services\Navigations\ContentRouteUpdateService;
use App\Services\Redis\Agency\RedisService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\Response;

class TripController extends Controller
{
    public function __construct(
        private readonly TripRepository $tripRepository,
        private readonly RedisService $redisService,
    ) {}

    public function index(Request $request)
    {
        $tripCount = Trip::where('agency_id', userAgency('id'))->where('initial_factory', 0)->count();

        if ($tripCount >= 1 && $tripCount < 2 && !userAgency()->setup_widget_complete) {
            $brevo = new BrevoService(intval(config('travel-sass.trip_cart_user_list_id')));
            $agency = userAgency();
            $res = $brevo->updateTourStatus($agency->user->email);
        }
        return TripResource::collection(Trip::filteredTripList());
    }

    public function default(): JsonResponse
    {
        $trip = Trip::create([
            'name'            => 'Add trip title',
            'slug'            => Str::random(12),
            'duration_type'   => DurationType::Day->value,
            'initial_factory' => 1,
            'is_active'       => 0,
            'user_id'         => auth()->id(),
            'agency_id'       => userAgency('id'),
        ]);

        return response()->json([
            'trip' => [
                'name' => $trip->name,
                'slug' => $trip->slug
            ]
        ], 200);
    }

    public function basicList()
    {
        try {
            $trips = Trip::filterByUserAgency()->select('name', 'slug')->where('is_published', 1)->where('is_active', 1)->where('initial_factory', 0)->orderBy('name')->get();
            return ApiResponse::success($trips);
        } catch (\Exception $e) {
            return ApiResponse::error([], $e->getMessage(), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function checkIfTripExists(string $slug)
    {
        $trip = Trip::where('agency_id', userAgency('id'))->where('slug', $slug)->exists();

        if (!$trip) {
            return ApiResponse::error([], "Trip Not Found");
        } else {
            return ApiResponse::success([], "Trip Found");
        }
    }

    public function update(TripRequest $request, string $slug): JsonResponse
    {
        $trip = Trip::where('agency_id', userAgency('id'))->where('slug', $slug)->first();

        $validatedData = $request->validated();

        // Create redirection if the slug is changed and update menu if slug or name is changed
        if ($trip && !$trip->initial_factory && ($trip->slug !== $validatedData['slug'] || $trip->name !== $validatedData['name'])) {
            ContentRouteUpdateService::handle($trip, $validatedData, 'tour', 'trip');
        }
        try {
            //            if ($request->filled('slug')) {
            //                $userTripSlugs = Trip::where('user_id', auth()->id())->where('initial_factory', 0)->whereNot('slug', $trip->slug)->pluck('slug')->toArray();
            //                if (in_array($request->slug, $userTripSlugs, true)) {
            //                    return response()->json(['errors' => ['slug' => ['Same slug cannot be used in multiple trips']]], 422);
            //                } else{
            //                    $validatedData['slug'] = $request->slug;
            //                }
            //            }
            $validatedData['slug']         = $request->slug;
            $validatedData['is_published'] = $request->has('is_published') ? booleanValToNum($request->is_published) : $trip->is_published;
            if ($validatedData['is_published'] == 1 && $trip->published_on == null) {
                $validatedData['published_on'] = now();
            }
            if ($request->has('destinations')) {
                $destinations = json_decode($request->destinations, true, 512, JSON_THROW_ON_ERROR);
                if (count($destinations)) {
                    $destinationIds = [];

                    foreach ($destinations as $destination) {
                        $destiny = TripDestination::where('name', $destination)->where(
                            'agency_id',
                            userAgency('id')
                        )->first();

                        if (isset($destiny->id)) {
                            $destinationIds[] = $destiny->id;
                        } else {
                            $newDestination   = TripDestinationTrip::firstOrCreate(
                                ['trip_destination_id' => $destiny->id],
                                ['trip_id' => $trip->id],
                            );
                            $destinationIds[] = $newDestination->id;
                        }
                        $trip->destinations()->sync($destinationIds);
                    }
                } else {
                    $savedTripDestinationIds = $trip->destinations()->get()->pluck(['id'])->toArray();
                    foreach ($savedTripDestinationIds as $tripDestinationTripId) {
                        TripDestinationTrip::where('trip_destination_id', $tripDestinationTripId)->where(
                            'trip_id',
                            $trip->id
                        )->delete();
                    }
                }
            } else {
                $savedTripDestinationIds = $trip->destinations()->get()->pluck(['id'])->toArray();

                foreach ($savedTripDestinationIds as $tripDestinationTripId) {
                    TripDestinationTrip::where('trip_destination_id', $tripDestinationTripId)->where(
                        'trip_id',
                        $trip->id
                    )->delete();
                }
            }

            if ($request->has('activities')) {
                $activities = json_decode($request->activities, true, 512, JSON_THROW_ON_ERROR);

                $activityIds = [];

                foreach ($activities as $activity) {
                    if (isset($activity['id'])) {
                        $activityIds[] = $activity['id'];
                    } else {
                        $newActivity   = TripActivity::firstOrCreate(
                            ['name' => $activity['label'], 'agency_id' => userAgency('id')],
                            ['slug' => Str::slugify(TripActivity::class, $activity['label'])]
                        );
                        $activityIds[] = $newActivity->id;
                    }
                }
                $trip->activities()->sync($activityIds);
            }

            if ($request->filled('gallery_ids')) {
                Galleryable::where([['galleryable_id', $trip->id], ['galleryable_type', Trip::class],])->delete();

                foreach (json_decode($request->gallery_ids, true) as $galleryId) {
                    $galleryImage = Gallery::select(['image'])->where('id', $galleryId)->first();
                    /**
                     * Create Tour Image Thumbnail
                     */
                    $thumbnailPath = GalleryService::makeThumbnail($galleryImage->image, 'storage/tour-thumbnails/', 500, 500);

                    GalleryService::updateOrCreateGalleryAssociations([
                        'gallery_id'       => $galleryId,
                        'galleryable_id'   => $trip->id,
                        'galleryable_type' => Trip::class,
                        'thumbnail_path'        => $thumbnailPath,
                    ]);
                }
            }

            $validatedData['difficulty_level_id'] = null;

            if ($request->has('difficulty_level')) {
                if ($difficulty = DifficultyLevel::whereSlug($request->difficulty_level)->where(
                    'agency_id',
                    userAgency('id')
                )->first()) {
                    $validatedData['difficulty_level_id'] = $difficulty->id;
                }
            }
            $validatedData['is_sticky']       = $request->has('is_sticky') ? $request->is_sticky : false;
            $validatedData['initial_factory'] = false;
            $validatedData['age_range']       = json_decode(
                $request->age_range,
                JSON_THROW_ON_ERROR,
                512,
                JSON_THROW_ON_ERROR
            );
            $trip->update($validatedData);
            if ($request->has('custom_category')) {
                $categoryIds = json_decode($request->custom_category, true);
                $validCategoryIds = CustomTourSubCategory::whereHas('customTourCategory', function ($query) {
                    $query->where('agency_id', userAgency('id'));
                })->whereIn('id', $categoryIds)->pluck('id')->toArray();
                $trip->customCategory()->sync($validCategoryIds);
            }
            return ApiResponse::created('Updated successfully', Response::HTTP_OK);
        } catch (\Exception $e) {
            return ApiResponse::error([], $e->getMessage(), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function show(string $slug, CustomFormService $customFormService): JsonResponse
    {
        $trip = Trip::where('agency_id', userAgency('id'))->where('slug', $slug)->first();
        $trip->description = $customFormService->decodeDescription(data_get($trip, 'description'));

        $difficultyLevel = DifficultyLevel::where('agency_id', userAgency('id'))->where(
            'id',
            $trip->difficulty_level_id
        )->first();
        $trip->load(['activities', 'destinations', 'galleries']);
        return ApiResponse::success([
            'trip' => new TripSingleResource($trip, $difficultyLevel)
        ]);
    }

    public function destroy(string $slug): JsonResponse
    {
        $trip = Trip::where('agency_id', userAgency('id'))->where('slug', $slug)->first();
        $this->redisService->flushAll('homepage-activities-list');
        $this->redisService->flushAll('homepage-post-list');
        $this->redisService->flushAll('homepage-destination-list');
        $this->redisService->flushAll('homepage-tour-list');
        $trip->forceDelete();

        return ApiResponse::noContent();
    }

    public function restore(string $slug): JsonResponse
    {
        $trip = Trip::where('agency_id', userAgency('id'))->where('slug', $slug)->first();

        $trip->restore();

        return ApiResponse::created('Restored successfully', Response::HTTP_OK);
    }

    public function forceDelete(string $tripSlug): JsonResponse
    {

        if (!$trip = Trip::with('bookings')->where('agency_id', userAgency('id'))->whereSlug($tripSlug)->first()) {
            return ApiResponse::error([], 'Tour not found');
        }
        if ($trip->bookings->isEmpty()) {
            $trip->forceDelete();
            return ApiResponse::success([], 'Trip deleted successfully');
        } else {
            return ApiResponse::error([], 'Trip has bookings and cannot be deleted');
        }

        return ApiResponse::noContent();
    }

    public function getDurations(): JsonResponse
    {
        return ApiResponse::success([
            'durations' => collect(DurationType::cases())->map(function ($duration) {
                return [
                    //                   added suffix 's' in the duration dropdown of TripGeneralSettings
                    'title' => $duration->name . '(s)',
                    'slug'  => $duration->value,
                ];
            })
        ]);
    }

    public function getActivities(): JsonResponse
    {
        return ApiResponse::success([
            'activities' => userAgency()?->activities()->select(['id', 'name as label'])->where('is_active', 1)->get()
        ]);
    }

    public function deleteSelectedTrips(Request $request): JsonResponse
    {
        Trip::where('agency_id', userAgency('id'))->whereIn('slug', $request->trip_slugs)->forceDelete();
        $this->redisService->flushAll('homepage-activities-list');
        $this->redisService->flushAll('homepage-post-list');
        $this->redisService->flushAll('homepage-destination-list');
        $this->redisService->flushAll('homepage-tour-list');

        return ApiResponse::success([], 'Trips deleted successfully');
    }

    public function saveTripExtraService($trip_slug)
    {

        try {
            if (request()->has('services')) {
                $services = request()->services;
                if ($trip = Trip::where(['slug' => $trip_slug, 'agency_id' => userAgency('id')])->first()) {
                    DB::table('trip_extra_services')->where('trip_id', $trip->id)->delete();
                    foreach ($services as $index => $service) {
                        if ($extraService = ExtraService::where(['slug' => $service, 'agency_id' => userAgency('id')])->first()) {
                            TripExtraService::updateOrCreate(['trip_id' => $trip->id, 'extra_service_id' => $extraService->id], ['order' => $index]);
                        }
                    }
                    $trip->update([
                        'is_published' => booleanValToNum(request()->is_published),
                        'published_on' => request()->has('published_on') && request()->published_on ? request()->published_on : $trip->published_on
                    ]);
                    if (!$trip->wasChanged()) {
                        app(TripCacheService::class)->updateCache($trip);
                    }
                }
                return ApiResponse::success([], 'Services arranged successfully');
            }
        } catch (\Exception $e) {
            return ApiResponse::error([], $e->getMessage(), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function clearTripExtraService(string $trip)
    {
        $_trip = Trip::where('agency_id', userAgency('id'))->where('slug', $trip)->first();
        $_trip->update(['is_published' => booleanValToNum(request()->is_published)]);
        DB::table('trip_extra_services')->where('trip_id', $_trip->id)->delete();
        return ApiResponse::created('Add-on updated successfully', Response::HTTP_OK);
    }

    public function getTripExtraService(string $slug)
    {
        $trip = Trip::where('agency_id', userAgency('id'))->where('slug', $slug)->first();

        return ApiResponse::success([
            'extraServices' => ExtraService::query()
                ->select(['extra_services.title', 'extra_services.slug'])
                ->join('trip_extra_services', 'extra_services.id', '=', 'trip_extra_services.extra_service_id')
                ->where('extra_services.agency_id', userAgency('id'))
                ->where('extra_services.status', 1)
                ->where('trip_extra_services.trip_id', $trip->id)
                ->orderBy('trip_extra_services.order')
                ->get()
        ], 'Fetched successfully');
    }

    public function arrangeTripExtraService()
    {
        try {
            if (!request()->has('services') || !request()->has('trip')) {
                return ApiResponse::error([], 'Missing required parameters', Response::HTTP_BAD_REQUEST);
            }

            $services = request()->services;
            $trip_slug = request()->trip;

            $trip = Trip::where(['slug' => $trip_slug, 'agency_id' => userAgency('id')])->first();
            if (!$trip) {
                return ApiResponse::error([], 'Trip not found', Response::HTTP_NOT_FOUND);
            }

            // Delete existing order entries for this trip
            TripExtraService::where('trip_id', $trip->id)->delete();

            // Create new order entries
            foreach ($services as $index => $service) {
                $extraService = ExtraService::where(['slug' => $service, 'agency_id' => userAgency('id')])->first();
                if ($extraService) {
                    TripExtraService::create([
                        'trip_id' => $trip->id,
                        'extra_service_id' => $extraService->id,
                        'order' => $index
                    ]);
                }
            }

            return ApiResponse::success([], 'Services arranged successfully');
        } catch (\Exception $e) {
            return ApiResponse::error([], $e->getMessage(), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }


    public function storeOtherInfo(Request $request, string $slug)
    {
        $request->validate(['other_info' => 'nullable']);
        $trip = Trip::where('agency_id', userAgency('id'))->whereSlug($slug)->first();
        if ($trip) {
            $trip->fill([
                'other_info'   => $request->other_info,
                'is_published' => $request->has('is_published') ? booleanValToNum($request->is_published) : $trip->is_published,
                'published_on' => $request->has('published_on') ? $request->published_on : ''
            ])->save();
            if (!$trip->wasChanged()) {
                app(TripCacheService::class)->updateCache($trip);
            }
            return ApiResponse::created('Other info stored successfully', Response::HTTP_OK);
        } else {
            return ApiResponse::error([], 'Tour not found');
        }
    }

    public function publish(string $slug)
    {
        $trip = Trip::where('slug', $slug)->where('agency_id', userAgency('id'))->first();

        if (!$trip) {
            return ApiResponse::error(message: 'Tour not found');
        }

        $trip->is_active = 1;
        $trip->save();
        $this->redisService->flushAll('homepage-activities-list');
        $this->redisService->flushAll('homepage-post-list');
        $this->redisService->flushAll('homepage-destination-list');
        $this->redisService->flushAll('homepage-tour-list');
        return ApiResponse::noContent();
    }

    public function draft(string $slug)
    {
        $trip = Trip::where('slug', $slug)->where('agency_id', userAgency('id'))->first();

        if (!$trip) {
            return ApiResponse::error(message: 'Tour not found');
        }

        $trip->is_active = 0;
        $trip->save();
        $this->redisService->flushAll('homepage-activities-list');
        $this->redisService->flushAll('homepage-post-list');
        $this->redisService->flushAll('homepage-destination-list');
        $this->redisService->flushAll('homepage-tour-list');
        return ApiResponse::noContent();
    }

    public function allTrips()
    {
        return ApiResponse::success([
            'trips' => userAgency()?->trips()->select(['id', 'name as label', 'duration_value_day', 'duration_type'])->where(
                'initial_factory',
                0
            )->where('is_active', 1)->get()
        ]);
    }

    public function getTripsForPageBuilder(Request $request)
    {
        $count           = 3;
        $layout_settings = $request->layout_settings ? ($request->layout_settings) : null;

        if ($layout_settings && $layout_settings[2]) {
            $count = $layout_settings[2]['value'] ?? 6;
        }
        if ($layout_settings && $layout_settings[3]) {
            if ($layout_settings[3]['value'] == 'tours_on_discount') {
                $trips = $this->tripRepository->getTrips(auth()->user()->id, $count, 'tours_on_discount');
            } elseif ($layout_settings[3]['value'] == 'latest_tours') {
                $trips = $this->tripRepository->getTrips(auth()->user()->id, $count);
            } else {
                if ($layout_settings[3]['trips_id']) {
                    $trip_ids = Arr::pluck($layout_settings[3]['trips_id'], 'id');
                    $trips    = $this->tripRepository->getTrips(auth()->user()->id, $count, 'custom', $trip_ids);
                } else {
                    $trips = $this->tripRepository->getTrips(auth()->user()->id, $count, 'custom', []);
                }
            }
        } else {
            $trips = $this->tripRepository->getTrips(auth()->user()->id, $count);
        }
        $agency = auth()->user()->agency;
        $currency = $agency->currency;
        $roundOffDiscount = $agency->getValue('round_off_discount');

        return ['trips' => TripPageBuilderResource::collection($trips), 'currency' => $currency, 'roundOffDiscount' => $roundOffDiscount];
    }

    public function generateSlug(Request $request)
    {
        $slug  = Str::slug($request->title, '-');
        $slugs = Trip::query()
            ->whereAgencyId(userAgency('id'))
            ->where('slug', 'like', $slug . '-%')
            ->pluck('slug');

        // Filter slugs that match the pattern $slug-<numeric_value>
        $numericSlugs = $slugs->filter(function ($s) use ($slug) {
            return preg_match('/^' . preg_quote($slug, '/') . '-\d+$/', $s);
        });

        // Extract the numeric part from the filtered slugs and find the maximum value
        $maxNumericValue = $numericSlugs->map(function ($s) use ($slug) {
            return (int) str_replace($slug . '-', '', $s);
        })->max();

        // Generate the new slug based on the maximum numeric value found
        $maxSlug = $maxNumericValue ? $slug . '-' . ($maxNumericValue + 1) : $slug;
        return response()->json(['slug' => $maxSlug]);
    }


    public function getTripRooms($tripSlug): JsonResponse
    {
        $trip = Trip::query()
            ->where('agency_id', userAgency('id'))
            ->where('slug', $tripSlug)
            ->first();

        return ApiResponse::success([
            'rooms' => TripRoomSettingResource::collection($trip->rooms()->get())
        ]);
    }

    public function updateTripRooms(TripRoomRequest $request, $tripSlug)
    {
        $trip = Trip::query()
            ->where('agency_id', userAgency('id'))
            ->where('slug', $tripSlug)
            ->first();
        if (!$trip) {
            return ApiResponse::error([], 'Trip not found');
        }
        foreach ($request->tripRooms as $room) {
            TripRoomSetting::updateOrCreate([
                'trip_id'                => $trip->id,
                'global_room_setting_id' => $room['global_room_setting_id'],
            ], [
                'price'        => $room['price'],
                'no_of_guests' => $room['no_of_guests'],
                'status'       => $room['status'],
            ]);
        }
        $trip->update([
            'is_published' => $request->has('is_published') ? booleanValToNum($request->is_published) : $trip->is_published,
            'published_on' => $request->has('published_on') && $request->published_on ? $request->published_on : $trip->published_on
        ]);
        if (!$trip->wasChanged()) {
            app(TripCacheService::class)->updateCache($trip);
        }
    }

    private function canAddDepositPayment()
    {
        $agency = userAgency();
        $agencyUsages = agencyUsages($agency->id);
        if ($agencyUsages['deposit_payment'] == 0) {
            return false;
        }
        return true;
    }

    public function saveDepositPayment(Request $request)
    {
        /**
         * Return with error message if deposit payment feature is not on subscribed plan.
         */
        if (!$this->canAddDepositPayment()) {
            return ApiResponse::error([], "Your plan does not have deposit payment feature enabled.", 422);
        }
        $request->validate([
            'depositType' => ['required', Rule::enum(DepositType::class)],
            'depositValue' => [
                'nullable',
                'numeric',
                function ($attribute, $value, $fail) use ($request) {
                    if ($request->depositType === 'percentage' && $value > 100) {
                        $fail('The deposit amount must not exceed 100%.');
                    }
                },
            ],
            'discountOnFullPayment' => ['nullable', 'boolean'],
            'discountOnFullPaymentValue' => [
                'required_if:discountOnFullPayment,true',
                'nullable',
                'numeric'
            ],
            'discountOnFullPaymentDescription' => ['nullable', 'string'],
        ], [
            'discountOnFullPaymentValue.required_if' => 'The discount value is required.',
        ]);

        $agency = auth()->user()->agency;
        $agency->update([
            'accept_deposit_payment' => $request->acceptDepositPayment,
            'deposit_type' => $request->depositType,
            'deposit_value' => $request->depositValue,
            'due_payment_reminder' => (int)$request->duePaymentReminder,
            'checkout_message' => $request->checkoutMessage,
            'deposit_for_late_bookings' => $request->depositForLateBookings,
            'discount_on_full_payment' => $request->discountOnFullPayment,
            'discount_on_full_payment_value' => $request->discountOnFullPaymentValue ?? 0,
            'discount_on_full_payment_description' => $request->discountOnFullPaymentDescription,
        ]);
        return ApiResponse::success([], 'Deposit payment settings saved successfully.');
    }

    public function getTripFilterActivities()
    {
        $activities = TripActivity::query()->where('agency_id', userAgency('id'))->get();
        $activities = $activities->map(function ($activity) {
            return [
                'value' => $activity->id,
                'label' => $activity->name,
            ];
        });
        $activities->prepend([
            'value' => null,
            'label' => 'All Activities',
        ]);
        return ApiResponse::success([
            'activities' => $activities
        ]);
    }

    public function getTripFilterDestinations()
    {
        $destinations = TripDestination::query()->where('agency_id', userAgency('id'))->get();
        $destinations = $destinations->map(function ($destination) {
            return [
                'value' => $destination->id,
                'label' => $destination->name,
            ];
        });
        $destinations->prepend([
            'value' => null,
            'label' => 'All Destinations',
        ]);
        return ApiResponse::success([
            'destinations' => $destinations
        ]);
    }

    public function getCustomTourSetting($tourTabId, $tripId)
    {
        $trip = Trip::find($tripId);
        $custom_tab = TourTabs::where('agency_id', userAgency('id'))->whereTargetId($tourTabId)->first();
        if (!$trip || !$custom_tab) {
            return ApiResponse::error([], 'Trip or custom tab not found');
        }
        $customTourTab = CustomTourTab::where('trip_id', $trip->id)->where('tour_tab_id', $custom_tab->id)->first();
        return ApiResponse::success([
            'customTourTab' => $customTourTab
        ]);
    }

    public function updateCustomTourSetting($tourTabId, $tripId, Request $request)
    {
        $trip = Trip::find($tripId);
        $custom_tab = TourTabs::where('agency_id', userAgency('id'))->whereTargetId($tourTabId)->first();
        if (!$trip || !$custom_tab) {
            return ApiResponse::error([], 'Trip or custom tab not found');
        }

        $trip->customTourTabs()->updateOrCreate([
            'tour_tab_id' => $custom_tab->id,
            'trip_id' => $trip->id
        ], [
            'description' => $request->custom_tour_setting
        ]);
        $trip->update([
            'is_published' => $request->has('is_published') ? booleanValToNum($request->is_published) : $trip->is_published,
            'published_on' => $request->has('published_on') && $request->published_on ? $request->published_on : $trip->published_on
        ]);
        if (!$trip->wasChanged()){
            app(TripCacheService::class)->updateCache($trip);
        }
        return ApiResponse::success([], 'Custom tour setting updated successfully');
    }
}
