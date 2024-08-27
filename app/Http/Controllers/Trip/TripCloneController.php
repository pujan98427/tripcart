<?php

namespace App\Http\Controllers\Trip;

use App\Http\Controllers\Controller;
use App\Models\Trip;
use App\Models\TripGroupDiscount;
use App\Models\TripItinerary;
use App\Models\TripMap;
use App\Response\ApiResponse;
use App\Services\GalleryService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TripCloneController extends Controller
{
    public function clone($tripId)
    {
        $trip = Trip::find($tripId);
        $previouslyClonedTrips = Trip::query()
            ->where("agency_id", userAgency("id"))
            ->where("slug", "like", $trip->slug . "%")
            ->get();

        $newTrip = $trip->replicateQuietly()->fill([
            "name" => $trip->name . " Copy",
            "slug" => Str::slug($trip->slug) . "-".$previouslyClonedTrips->count(),
        ]);

        try {
            DB::beginTransaction();

            $newTrip->save();


            if ($trip->galleries->count()) {
//               sort galleries by id
                $galleries = $trip->galleries()->orderBy('galleryables.id', 'asc')->get();

                foreach ($galleries as $gallery) {
                    GalleryService::updateOrCreateGalleryAssociations(['gallery_id' => $gallery->id, 'galleryable_id' => $newTrip->id, 'galleryable_type' => Trip::class]);
                }
            }

            //attach destinations
            if ($trip->destinations->count()) {
                $newTrip->destinations()->attach($trip->destinations->pluck("id"));
            }


            //attach trip activities
            if ($trip->activities->count()) {
                $newTrip->activities()->attach($trip->activities->pluck("id"));
            }

            //clone itineraries and related meals
            if ($trip->itineraries->count()) {
                $trip->itineraries->map(function ($itinerary) use ($newTrip) {
                    $newItinerary = $newTrip->itineraries()->create($itinerary->replicate()->fill(["slug" => Str::slugify(TripItinerary::class, $itinerary->title)])->toArray());
                    $newItinerary->meals()->attach($itinerary->meals()->pluck("trip_meals.id"));

                    //clone galleries record
                    foreach ($itinerary->galleries as $gallery) {
                        GalleryService::updateOrCreateGalleryAssociations(['gallery_id' => $gallery->pivot->gallery_id, 'galleryable_id' => $newItinerary->id, 'galleryable_type' => TripItinerary::class]);
                    }
                });
            }


            //clone includes excludes
            if ($trip->include_excludes) {
                $newTrip->include_excludes()->create($trip->include_excludes->replicate()->toArray());
            }


            //clone prices and group discounts
            if ($trip->prices->count()) {
                $trip->prices->map(function ($price) use ($newTrip) {
                    $newPrice = $newTrip->prices()->create($price->replicate()->toArray());
                    if ($price->groupDiscounts) {
                        $price->groupDiscounts->map(function ($groupDiscount) use ($newPrice) {
                            TripGroupDiscount::create($groupDiscount->replicate()->fill(["discountable_id" => $newPrice->id])->toArray());
                        });
                    }
                });
            }

            //clone trip date infos
            if ($trip->dates->count()) {
                $trip->dates->map(function ($tripDate) use ($newTrip) {
                    $newTripDate = $newTrip->dates()->create($tripDate->replicate()->fill(["slug" => $tripDate->slug . Str::random()])->toArray());

                    //trip date prices
                    if ($tripDate->prices->count()) {
                        $tripDate->prices->map(function ($tripDatePrice) use ($newTripDate) {
                            $newTripDatePrice = $newTripDate->prices()->create($tripDatePrice->replicate()->toArray());

                            //trip group discounts
                            if ($tripDatePrice->groupDiscounts->count()) {
                                $tripDatePrice->groupDiscounts->map(function ($groupDiscount) use ($newTripDatePrice) {
                                    TripGroupDiscount::create($groupDiscount->replicate()->fill(["discountable_id" => $newTripDatePrice->id])->toArray());
                                });
                            }
                        });
                    }
                });
            }

            //clone trip add-ons
            if ($trip->extraServices->count()) {
                $newTrip->extraServices()->attach($trip->extraServices->pluck("id"));
            }

            //clone tour infos
            if ($trip->userTripInfos->count()) {
                $newTrip->userTripInfos()->createMany($trip->userTripInfos->toArray());
            }

            //clone tour map
            if ($trip->map) {
                $newMap = $newTrip->map()->create($trip->map->toArray());
                if ($trip->map->galleries->count()) {
                    $trip->map->galleries->map(function ($gallery) use ($newMap) {
                        GalleryService::updateOrCreateGalleryAssociations([
                            'gallery_id' => $gallery->id,
                            'galleryable_id' => $newMap->id,
                            'galleryable_type' => TripMap::class
                        ]);
                    });
                }
            }

            //clone faqs
            if ($trip->faqs->count()) {
                $newTrip->faqs()->createMany($trip->faqs->toArray());
                $newTrip->faq_section_title = $trip->faq_section_title;
                $newTrip->save();
            }

            //clone other info
            $newTrip->update(['other_info' => $trip->other_info]);

            DB::commit();

            return ApiResponse::success([], "Trip cloned successfully!");

        } catch (\Exception $e) {
            DB::rollBack();
            return ApiResponse::error([], "Could not clone contact system admin");
        }

    }
}
