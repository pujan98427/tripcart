<?php

namespace Database\Factories;

use App\Models\TripIncludeExclude;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

class TripIncludeExcludeFactory extends Factory
{
    protected $model = TripIncludeExclude::class;

    public function definition(): array
    {
        return [
            'includes_title' => $this->faker->word(),
            'includes_list' => $this->faker->word(),
            'excludes_title' => $this->faker->word(),
            'excludes_list' => $this->faker->word(),
            'trip_id' => $this->faker->numberBetween(1,20),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ];
    }
}
