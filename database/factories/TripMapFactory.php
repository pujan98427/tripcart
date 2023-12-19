<?php

namespace Database\Factories;

use App\Models\TripMap;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class TripMapFactory extends Factory
{
    protected $model = TripMap::class;

    public function definition(): array
    {
        return [
            'title' => $this->faker->word(),
            'iframe' => $this->faker->word(),
            'trip_id' => $this->faker->numberBetween(1,20),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ];
    }
}
