<?php

namespace Database\Factories;

use App\Models\CoffeeShop;
use App\Models\District;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CoffeeShop>
 */
class CoffeeShopFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'district_id' => District::factory(),
            'slug' => fake()->unique()->slug(),
            'name' => 'Kedai uji '.fake()->word(),
            'address' => 'Alamat sintetis untuk pengujian',
            'latitude' => -7.9670000,
            'longitude' => 110.6000000,
            'status' => 'draft',
            'verification_status' => 'pending',
        ];
    }
}
