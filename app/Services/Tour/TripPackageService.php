<?php

namespace App\Services\Tour;

use App\CacheService\TripCacheService;
use App\Enums\GroupDiscountType;
use App\Enums\TripPackageType;
use App\Models\Galleryable;
use App\Models\Trip;
use App\Models\TripDatePrice;
use App\Models\TripGroupDiscount;
use App\Models\TripPackage;
use App\Models\TripPrice;
use App\Models\TripPriceCategory;
use App\Services\GalleryService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class TripPackageService
{
    public function storePackages(Trip $trip, array $request): bool
    {
        try {
            DB::beginTransaction();

            // Delete prices and related data for removed categories before bulk delete
            $this->deleteRemovedCategoryPricesForPackages($trip, $request);

            $this->bulkDeleteExistingData($trip);

            $categories = TripPriceCategory::where('agency_id', userAgency('id'))
                ->get(['id', 'slug', 'is_default']);

            $tripPriceCategories = $categories->mapWithKeys(fn($category) => [$category->slug => $category->id])->all();
            $tripPriceCategory = TripPriceCategory::where('agency_id', userAgency('id'))
                ->where('slug', $request['primary_price_category_slug'])
                ->first();

            // Ensure trip has at least one date
            $this->ensureTripHasDate($trip);

            $tripDates = $trip->dates()->with('prices')->get();

            // Prepare data for bulk insertion
            $groupDiscounts               = [];
            $tripDatePrices               = [];
            $toDeleteTripDatePrices       = [];
            $packageSlugsToUpdatedOrCreated = [];
            foreach ($request['packages'] as $packageData) {
                if (!empty($packageData['general']['slug'])) {
                    $packageSlugsToUpdatedOrCreated[] = $packageData['general']['slug'];
                }

                $package = TripPackage::query()->updateOrCreate([
                    'slug' => ($packageData['general']['slug']) ?? Str::uuid()->toString(),
                ], [
                    'trip_id'     => $trip->id,
                    'name'        => $packageData['general']['name'],
                    'label'       => $packageData['general']['label'],
                    'is_default'  => $packageData['general']['is_default'],
                    'highlights'  => json_encode($packageData['details']['highlights'], JSON_THROW_ON_ERROR),
                    'description' => json_encode($packageData['details']['description'], JSON_THROW_ON_ERROR),
                ]);

                if ($package->wasRecentlyCreated) {
                    $packageSlugsToUpdatedOrCreated[] = $package->slug;
                }

                foreach ($packageData['priceCategories'] as $category) {
                    $tripPrice = TripPrice::create([
                        'trip_id'                => $trip->id,
                        'trip_price_category_id' => $tripPriceCategories[$category['key']],
                        'is_default'             => $package->is_default && ($category['key'] == $tripPriceCategory->slug),
                        'trip_package_id'        => $package->id,
                        'selling_price'          => $category['selling_price'],
                        'crossed_price'          => $category['crossed_price'] ?? null,
                        'min_pax'                => $category['min_pax'],
                        'max_pax'                => $category['max_pax'],
                        'has_group_discount'     => $category['is_group_discount_enabled'],
                        'group_discount_type'    => GroupDiscountType::GROUP_RANGE_DISCOUNT->value,
                    ]);

                    // Prepare trip date prices for this category
                    $this->prepareTripDatePrices($tripPrice, $category, $tripDates, $tripDatePrices, $toDeleteTripDatePrices);

                    // Handle group discounts
                    if (!empty($category['group_discounts']) && $category['is_group_discount_enabled']) {
                        $this->prepareGroupDiscounts($tripPrice, $category['group_discounts'], $groupDiscounts);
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
            $trip->packages()->whereNotIn('slug', $packageSlugsToUpdatedOrCreated)->delete();

            //            delete single package trip date prices
            $toDeleteTripDatePrices = array_filter($toDeleteTripDatePrices);
            $toDeleteTripDatePrices = array_unique($toDeleteTripDatePrices);
            if (!empty($toDeleteTripDatePrices)) {
                DB::table('trip_date_prices')->whereIn('id', $toDeleteTripDatePrices)->delete();
            }

            // Bulk insert group discounts if any
            if (!empty($groupDiscounts)) {
                TripGroupDiscount::insert($groupDiscounts);
            }

            // Bulk insert trip date prices if any
            if (!empty($tripDatePrices)) {
                DB::table('trip_date_prices')->insert($tripDatePrices);
            }


            $tripUpdateData = [
                'is_published'                   => booleanValToNum($request['is_published']),
                'deposit_type'                   => $request['deposit_type'],
                'deposit_value'                  => $request['deposit_value'],
                'package_type'                   => TripPackageType::MULTIPLE->value,
                'primary_trip_price_category_id' => $tripPriceCategory->id
            ];
            if (request()->has('is_deposit_amount_enabled')) {
                $tripUpdateData['is_deposit_amount_enabled'] = booleanValToNum($request['is_deposit_amount_enabled']);
            }
            if (request()->has('published_on') && request()->published_on) {
                $tripUpdateData['published_on'] = request()->published_on;
            }

            $trip->update($tripUpdateData);

            DB::commit();
            if (!$trip->wasChanged()) {
                app(TripCacheService::class)->updateCache($trip);
            }
            return true;
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Package save failed: ' . $e->getMessage());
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

    // Extract trip date creation logic
    public function ensureTripHasDate(Trip $trip): void
    {
        if ($trip->dates()->count() === 0) {
            $trip->dates()->create([
                'slug' => Str::random(),
                'starting_at' => now(),
                'total_pax' => null,
                'cutoff_time' => '',
                'cutoff_type' => 'day',
                'repeat_enabled' => true,
                'repeats' => json_encode([
                    'in' => 'daily',
                    'when' => []
                ]),
                'repeat_ends_at' => null
            ]);
        }
    }

    /**
     * Prepare trip date prices for a given category
     */
    private function prepareTripDatePrices(
        TripPrice $tripPrice,
        array $category,
        Collection $tripDates,
        array &$tripDatePrices,
        array &$toDeleteTripDatePrices
    ): void {
        foreach ($tripDates as $tripDate) {
            // Get IDs of prices to delete and merge them into the main array
            $toDeleteTripDatePrices = array_merge(
                $toDeleteTripDatePrices,
                $tripDate->prices->whereNull('trip_package_id')->pluck('id')->toArray()
            );

            $existingPrice = DB::table('trip_date_prices')
                ->where('trip_date_id', $tripDate->id)
                ->where('trip_price_category_id', $tripPrice->trip_price_category_id)
                ->where('trip_package_id', $tripPrice->trip_package_id)
                ->exists();

            if (!$existingPrice) {
                $tripDatePrices[] = [
                    'trip_date_id'           => $tripDate->id,
                    'trip_price_category_id' => $tripPrice->trip_price_category_id,
                    'trip_package_id'        => $tripPrice->trip_package_id,
                    'selling_price'          => $category['selling_price'],
                    'crossed_price'          => $category['crossed_price'] ?? null,
                    'selling_type'           => 'per_person', // Default value
                    'group_discount_type'    => GroupDiscountType::GROUP_RANGE_DISCOUNT->value,
                    'has_group_discount'     => false,
                    'created_at'             => now(),
                    'updated_at'             => now(),
                ];
            }
        }
    }

    /**
     * Prepare group discounts for bulk insertion
     */
    private function prepareGroupDiscounts(
        TripPrice $tripPrice,
        array $discounts,
        array &$groupDiscounts
    ): void {
        foreach ($discounts as $discount) {
            $groupDiscounts[] = [
                'discountable_type' => TripPrice::class,
                'discountable_id' => $tripPrice->id,
                'min_person' => $discount['min_person'],
                'max_person' => $discount['max_person'],
                'price' => $discount['price'],
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }
    }

    /**
     * Delete TripPrice, TripDatePrice records and their group discounts for categories that are no longer in the request (for multiple packages)
     */
    private function deleteRemovedCategoryPricesForPackages(Trip $trip, array $request): void
    {
        // Get all category keys from all packages in the request
        $requestCategorySlugs = [];
        foreach ($request['packages'] as $packageData) {
            if (isset($packageData['priceCategories'])) {
                foreach ($packageData['priceCategories'] as $category) {
                    $requestCategorySlugs[] = $category['key'];
                }
            }
        }

        // Remove duplicates
        $requestCategorySlugs = array_unique($requestCategorySlugs);

        if (empty($requestCategorySlugs)) {
            return;
        }

        // Get category IDs from slugs
        $categoryIds = TripPriceCategory::where('agency_id', userAgency('id'))
            ->whereIn('slug', $requestCategorySlugs)
            ->pluck('id')
            ->toArray();

        if (empty($categoryIds)) {
            return;
        }

        // Get all trip dates for this trip
        $tripDateIds = $trip->dates()->pluck('id')->toArray();

        if (!empty($tripDateIds)) {
            // Delete TripDatePrice records package-wise
            $this->deletePackageSpecificTripDatePrices($trip, $request, $tripDateIds);
        }
    }

    /**
     * Delete TripDatePrice records package-wise for categories that are no longer in each package
     */
    private function deletePackageSpecificTripDatePrices(Trip $trip, array $request, array $tripDateIds): void
    {
        // Get category mapping for slug to ID conversion
        $allCategories = TripPriceCategory::where('agency_id', userAgency('id'))
            ->get(['id', 'slug'])
            ->keyBy('slug');

        // Get existing packages for this trip
        $existingPackages = $trip->packages()->get(['id', 'slug']);

        foreach ($request['packages'] as $packageData) {
            $packageSlug = $packageData['general']['slug'] ?? null;

            if (!$packageSlug) {
                continue;
            }

            // Find the existing package
            $existingPackage = $existingPackages->where('slug', $packageSlug)->first();

            if (!$existingPackage) {
                continue;
            }

            // Get categories for this specific package from request
            $packageCategoryIds = [];
            if (isset($packageData['priceCategories'])) {
                foreach ($packageData['priceCategories'] as $category) {
                    if (isset($allCategories[$category['key']])) {
                        $packageCategoryIds[] = $allCategories[$category['key']]->id;
                    }
                }
            }

            if (empty($packageCategoryIds)) {
                // If no categories in this package, delete all TripDatePrice records for this package
                $tripDatePriceIdsToDelete = TripDatePrice::whereIn('trip_date_id', $tripDateIds)
                    ->where('trip_package_id', $existingPackage->id)
                    ->pluck('id')
                    ->toArray();
            } else {
                // Delete TripDatePrice records for this package that have categories not in the new list
                $tripDatePriceIdsToDelete = TripDatePrice::whereIn('trip_date_id', $tripDateIds)
                    ->where('trip_package_id', $existingPackage->id)
                    ->whereNotIn('trip_price_category_id', $packageCategoryIds)
                    ->pluck('id')
                    ->toArray();
            }

            if (!empty($tripDatePriceIdsToDelete)) {
                // Delete group discounts for the date prices being removed
                TripGroupDiscount::where('discountable_type', TripDatePrice::class)
                    ->whereIn('discountable_id', $tripDatePriceIdsToDelete)
                    ->delete();

                // Delete the TripDatePrice records
                TripDatePrice::whereIn('id', $tripDatePriceIdsToDelete)->delete();
            }
        }
    }
}
