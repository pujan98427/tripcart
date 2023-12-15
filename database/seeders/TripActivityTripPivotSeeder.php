<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TripActivityTripPivotSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        for ($i = 1; $i<=10; $i++) {
            DB::table('trip_activity_trip')->insert([
                'trip_activity_id' => $i,
                'trip_id' => $i,
            ]);
        }
    }
}
