<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TripDestinationTripPivotSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        for ($i = 1; $i<=10; $i++) {
            DB::table('trip_destination_trip')->insert([
                'trip_destination_id' => $i,
                'trip_id' => $i,
            ]);
        }
    }
}
