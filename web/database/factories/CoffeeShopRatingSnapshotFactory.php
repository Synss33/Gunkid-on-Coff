<?php

namespace Database\Factories;

use App\Models\CoffeeShop;
use App\Models\CoffeeShopRatingSnapshot;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CoffeeShopRatingSnapshot>
 */
class CoffeeShopRatingSnapshotFactory extends Factory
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
            'provider' => 'google_places',
            'rating' => '4.5000',
            'rating_count' => 10,
            'source_url' => 'https://example.test/rating',
            'captured_at' => now(),
            'is_current' => false,
        ];
    }
}
