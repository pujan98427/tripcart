<?php

namespace Database\Factories;

use App\Models\TripItinerary;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class TripItineraryFactory extends Factory
{
    protected $model = TripItinerary::class;

    public function definition(): array
    {
        $title = $this->faker->unique()->word();
        return [
            'title' => $title,
            'slug' => Str::slug($title),
            'day' => $this->faker->word(),
            'meals' => $this->faker->word(),
            'duration' => $this->faker->word(),
            'accommodation' => $this->faker->word(),
            'description' => $this->faker->text(),
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
            'trip_id' => $this->faker->numberBetween(1, 20),
        ];
    }
}
