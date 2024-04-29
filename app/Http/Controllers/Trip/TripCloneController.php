<?php

namespace App\Http\Controllers\Trip;

use App\Http\Controllers\Controller;
use App\Models\Trip;
use App\Models\TripGroupDiscount;
use App\Models\TripItinerary;
use App\Response\ApiResponse;
use App\Services\GalleryService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TripCloneController extends Controller
{
    public function clone(Trip $trip)
    {
        $newTrip = $trip->replicateQuietly()->fill([
            "name" => $trip->name. " Copy",
            "slug" => Str::slugify(Trip::class, $trip->name),
        ]);

        try {
            DB::beginTransaction();

            $newTrip->save();


            if ($trip->galleries) {
                foreach ($trip->galleries as $gallery) {
                    GalleryService::updateOrCreateGalleryAssociations(['gallery_id' => $gallery->id, 'galleryable_id' => $newTrip->id, 'galleryable_type' => Trip::class]);
                }
            }

            //attach destinations
            if ($trip->destinations){
                $newTrip->destinations()->attach($trip->destinations->pluck("id"));
            }


            //attach trip activities
            if ($trip->activities){
                $newTrip->activities()->attach($trip->activities->pluck("id"));
            }

            //clone itineraries and related meals
            if ($trip->itineraries){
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
            if ($trip->prices){
                $trip->prices->map(function ($price) use ($newTrip) {
                    $newPrice = $newTrip->prices()->create($price->replicate()->toArray());
                    if ($price->groupDiscounts) {
                        $price->groupDiscounts->map(function ($groupDiscount) use ($newPrice){
                           TripGroupDiscount::create($groupDiscount->replicate()->fill(["discountable_id" => $newPrice->id])->toArray());
                        });
                    }
                });
            }

            DB::commit();

            return ApiResponse::success([], "Trip cloned successfully!");

        } catch (\Exception $e) {
            DB::rollBack();
            dd($e);
            return ApiResponse::error([], "Could not clone contact system admin");
        }

    }
}
