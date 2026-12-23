<?php

namespace Database\Factories;

use App\Models\CoffeeShop;
use App\Models\MenuItem;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MenuItem>
 */
class MenuItemFactory extends Factory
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
            'item_code' => fake()->unique()->bothify('TEST-####'),
            'name' => 'Kopi reguler uji',
            'category' => 'coffee',
            'price_rp' => 15000,
            'is_price_reference' => true,
            'source_type' => 'admin_input',
            'source_reference' => 'Data sintetis untuk pengujian',
            'verification_status' => 'pending',
        ];
    }
}
