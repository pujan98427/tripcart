<?php

namespace App\Services\Tour;

use App\Enums\GroupDiscountType;
use App\Enums\TripPackageType;
use App\Models\Galleryable;
use App\Models\Trip;
use App\Models\TripGroupDiscount;
use App\Models\TripPackage;
use App\Models\TripPrice;
use App\Models\TripPriceCategory;
use App\Services\GalleryService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class TripPackageService
{
    public function storePackages(Trip $trip, array $request): bool
    {
        try {
            DB::beginTransaction();
            $this->bulkDeleteExistingData($trip);

            $tripPriceCategories = TripPriceCategory::query()
                ->select('id', 'slug as key')
                ->where('agency_id', $trip->agency_id)
                ->pluck('id', 'key');


            // Prepare data for bulk insertion
            $groupDiscounts  = [];
            $packageIdsToUpdatedOrCreated = [];
            foreach ($request['packages'] as $packageData) {
                if (!empty($packageData['general']['slug'])) {
                    $packageIdsToUpdatedOrCreated[] = $packageData['general']['slug'];
                }

                $package = TripPackage::query()->updateOrCreate([
                    'id' => $packageData['general']['slug'],
                ],[
                    'trip_id'     => $trip->id,
                    'name'        => $packageData['general']['name'],
                    'label'       => $packageData['general']['label'],
                    'is_default'  => $packageData['general']['is_default'],
                    'highlights'  => json_encode($packageData['details']['highlights'], JSON_THROW_ON_ERROR),
                    'description' => json_encode($packageData['details']['description'], JSON_THROW_ON_ERROR),
                ]);

                if ($package->wasRecentlyCreated) {
                    $packageIdsToUpdatedOrCreated[] = $package->id;
                }

                foreach ($packageData['priceCategories'] as $category) {
                    $tripPrice = TripPrice::create([
                        'trip_id'                => $trip->id,
                        'trip_price_category_id' => $tripPriceCategories[$category['key']],
                        'trip_package_id'        => $package->id,
                        'selling_price'          => $category['selling_price'],
                        'crossed_price'          => $category['crossed_price'],
                        'min_pax'                => $category['min_pax'],
                        'max_pax'                => $category['max_pax'],
                        'has_group_discount'     => $category['is_group_discount_enabled'],
                        'group_discount_type'    => GroupDiscountType::GROUP_RANGE_DISCOUNT->value,
                    ]);


                    if (!empty($category['group_discounts']) && $category['is_group_discount_enabled']) {
                        foreach ($category['group_discounts'] as $discount) {
                            $groupDiscounts[] = [
                                'discountable_type' => TripPrice::class,
                                'discountable_id'   => $tripPrice->id,
                                'min_person'        => $discount['min_person'],
                                'max_person'        => $discount['max_person'],
                                'price'             => $discount['price'],
                                'created_at'        => now(),
                                'updated_at'        => now(),
                            ];
                        }
                    }
                }

                //store galleries
                if (!empty($packageData['details']['gallery'])) {
                    foreach ($packageData['details']['gallery'] as $gallery) {
                        GalleryService::updateOrCreateGalleryAssociations([
                            'gallery_id'       => $gallery['id'],
                            'galleryable_id'   => $package->id,
                            'galleryable_type' => TripPackage::class,
                            'thumbnail_path'   => $gallery['thumbnail'],
                        ]);
                    }
                }
            }
//            delete packages that are not in the updated list
            $trip->packages()->whereNotIn('id', $packageIdsToUpdatedOrCreated)->delete();

            // Bulk insert group discounts if any
            if (!empty($groupDiscounts)) {
                TripGroupDiscount::insert($groupDiscounts);
            }

            $trip->update([
                'is_published'  => booleanValToNum($request['is_published']),
                'deposit_type'  => $request['deposit_type'],
                'deposit_value' => $request['deposit_value'],
                'package_type'  => TripPackageType::MULTIPLE->value,
            ]);

            DB::commit();
            return true;
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Package save failed: '.$e->getMessage());
            return false;
        }
    }

    /**
     * @param  Trip  $trip
     * @return void
     */
    public function bulkDeleteExistingData(Trip $trip): void
    {
        // Bulk delete existing data
        $existingPriceIds = $trip->prices()->pluck('id')->toArray();
        if (!empty($existingPriceIds)) {
            TripGroupDiscount::where('discountable_type', TripPrice::class)
                ->whereIn('discountable_id', $existingPriceIds)
                ->delete();
            $trip->prices()->delete();
            Galleryable::whereIn('galleryable_id', $trip->packages->pluck('id'))
                ->where('galleryable_type', TripPackage::class)
                ->delete();
        }
    }
}
