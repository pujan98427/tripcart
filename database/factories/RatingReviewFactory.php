<?php

namespace Database\Factories;

use App\Enums\ReviewType;
use App\Models\Agency;
use Illuminate\Database\Eloquent\Factories\Factory;

class RatingReviewFactory extends Factory
{
    public function definition(): array
    {
        return [
            'type' => $this->faker->randomElement(ReviewType::cases())->value,
            'agency_id' => Agency::factory(),
            'username' => $this->faker->name(),
            'rating' => $this->faker->randomFloat(1, 1, 5),
            'title' => $this->faker->sentence(),
            'description' => $this->faker->paragraph(),
            'user_avatar' => $this->faker->imageUrl(),
            'review_time' => $this->faker->dateTimeThisYear(),
        ];
    }
} 