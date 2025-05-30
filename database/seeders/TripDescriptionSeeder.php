<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TripDescriptionSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('trips')->orderBy('id')->chunk(100, function ($trips) {
            foreach ($trips as $trip) {
                $description = json_decode($trip->description, true);

                if (!$description || !isset($description['blocks'])) {
                    continue;
                }

                $modified = false;

                foreach ($description['blocks'] as &$block) {
                    if ($block['type'] === 'nestedList') {
                        $block['type'] = 'list';
                        $modified = true;
                    }
                }

                if ($modified) {
                    DB::table('trips')
                        ->where('id', $trip->id)
                        ->update(['description' => json_encode($description)]);
                }
            }
        });

        $this->command->info('Trips nestedList types converted to list.');
    }
}
