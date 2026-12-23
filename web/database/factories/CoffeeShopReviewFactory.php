<?php

namespace Database\Factories;

use App\Models\CoffeeShop;
use App\Models\CoffeeShopReview;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CoffeeShopReview>
 */
class CoffeeShopReviewFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'coffee_shop_id' => CoffeeShop::factory(),
            'name' => fake()->name(),
            'email' => fake()->safeEmail(),
            'rating' => fake()->numberBetween(1, 5),
            'comment' => fake()->sentence(10),
            'suggestion' => fake()->optional()->sentence(8),
            'status' => 'pending',
        ];
    }

    public function approved(): static
    {
        return $this->state(fn (): array => ['status' => 'approved', 'moderated_at' => now()]);
    }

    public function rejected(): static
    {
        return $this->state(fn (): array => ['status' => 'rejected', 'moderated_at' => now()]);
    }
}
