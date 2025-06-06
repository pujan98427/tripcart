<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TripOtherSeeder extends Seeder
{
    public function run(): void
    {
        $updatedTour = 0;
        $updatedTripIds = [];
        DB::table('trips')->orderBy('id')->chunk(100, function ($trips) use (&$updatedTour, &$updatedTripIds) {
            foreach ($trips as $trip) {
                $other_info = json_decode($trip->other_info, true);

                if (!$other_info || !isset($other_info['blocks'])) {
                    continue;
                }

                $modified = false;

                foreach ($other_info['blocks'] as &$block) {
                    if ($block['type'] === 'nestedList') {
                        $block['type'] = 'list';
                        $modified = true;
                    }
                }

                if ($modified) {
                    $updatedTour = $updatedTour + 1;
                    $updatedTripIds[] = $trip->id;
                    DB::table('trips')
                        ->where('id', $trip->id)
                        ->update(['other_info' => json_encode($other_info)]);
                }
            }
        });

        $this->command->info('Trips other nestedList types converted to list and updated: ' . $updatedTour . ' trips.');
        if (!empty($updatedTripIds)) {
            $this->command->info('Updated trip IDs: ' . implode(', ', $updatedTripIds));
        }
    }
}
