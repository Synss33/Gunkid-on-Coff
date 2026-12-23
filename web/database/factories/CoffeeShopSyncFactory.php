<?php

namespace Database\Factories;

use App\Models\CoffeeShopSync;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CoffeeShopSync>
 */
class CoffeeShopSyncFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'source' => 'google_places',
            'query' => 'query sintetis',
            'started_at' => now(),
            'created_count' => 0,
            'updated_count' => 0,
            'skipped_count' => 0,
            'failed_count' => 0,
        ];
    }
}
