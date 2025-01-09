<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Post>
 */
class PostFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title'       => $this->faker->sentence,
            'slug'        => $this->faker->slug,
            'description' => null,
            'agency_id'   => 1,
            'user_id'     => 1,
            'published'   => true,
        ];
    }

    /**
     * set post agency
     */
    public function agency($agency_id): static
    {
        return $this->state(fn(array $attributes) => [
            'agency_id' => $agency_id,
        ]);
    }

    /**
     * set post agency
     */
    public function user($user_id): static
    {
        return $this->state(fn(array $attributes) => [
            'user_id' => $user_id,
        ]);
    }
}
