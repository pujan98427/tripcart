<?php

namespace Database\Seeders;

use App\Models\TripActivity;
use App\Models\TripDestination;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class TripFunctionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $activities = ['Boating', 'Hiking', 'Rafting', 'Fishing', 'Hunting', 'Cycling', 'Skiing', 'Rock climbing'];

        array_walk($activities, function ($activity) {
            TripActivity::create([
                'name' => $activity,
                'slug' => Str::slug($activity),
                'is_active' => 1,
                'user_id' => User::latest('id')->first('id')->id,
            ]);
        });

        $destinations = ['Pokhara', 'Sagarmatha', 'Sauraha', 'Rara tal', 'Karnali Bridge', 'Pathivara Mandir', 'Illam', 'Pashupatinath Mandir', 'Dhorpatan Nikunja', 'Trishuli River'];

        array_walk($destinations, function ($destination) {
            TripDestination::create([
                'name' => $destination,
                'slug' => Str::slug($destination),
                'is_active' => 1,
                'user_id' => User::latest('id')->first()->id,
                'parent_id' => TripDestination::first('id')->id,
            ]);
        });
    }
}
