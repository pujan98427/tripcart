<?php

namespace Database\Seeders;

use App\Models\Agency;
use App\Models\Trip;
use Illuminate\Database\Seeder;

class TripPrimaryCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get all agencies with their default price categories
        $agencies = Agency::with('defaultPriceCategory')->get();

        $updatedCount = 0;
        $skippedCount = 0;

        foreach ($agencies as $agency) {
            // Check if agency has a default price category
            if ($agency->defaultPriceCategory) {
                $defaultCategoryId = $agency->defaultPriceCategory->id;

                // Use mass update instead of iterating through each trip
                $affectedRows = $agency->trips()
                    ->whereNull('primary_trip_price_category_id')
                    ->update([
                        'primary_trip_price_category_id' => $defaultCategoryId
                    ]);

                $updatedCount += $affectedRows;

                if ($affectedRows > 0) {
                    $this->command->info("Updated {$affectedRows} trips for agency ID {$agency->id} with default price category {$defaultCategoryId}");
                }
            } else {
                // Count trips that would be skipped due to no default category
                $skippedTripsCount = $agency->trips()
                    ->whereNull('primary_trip_price_category_id')
                    ->count();

                $skippedCount += $skippedTripsCount;

                if ($skippedTripsCount > 0) {
                    $this->command->warn("No default price category found for agency ID {$agency->id}. Skipped {$skippedTripsCount} trips.");
                }
            }
        }

        $this->command->info("Completed! Updated {$updatedCount} trips. Skipped {$skippedCount} trips due to missing default categories.");
    }
}
