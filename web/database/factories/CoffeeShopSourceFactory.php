<?php

namespace Database\Factories;

use App\Models\CoffeeShop;
use App\Models\CoffeeShopSource;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CoffeeShopSource>
 */
class CoffeeShopSourceFactory extends Factory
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
            'source_type' => 'admin_input',
            'source_reference' => 'Data sintetis untuk pengujian',
            'captured_at' => now(),
        ];
    }
}
