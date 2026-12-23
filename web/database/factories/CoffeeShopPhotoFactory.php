<?php

namespace Database\Factories;

use App\Models\CoffeeShop;
use App\Models\CoffeeShopPhoto;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CoffeeShopPhoto>
 */
class CoffeeShopPhotoFactory extends Factory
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
            'path' => 'tests/placeholder.jpg',
            'alt_text' => 'Foto uji',
            'credit' => 'Pengujian',
            'sort_order' => 0,
        ];
    }
}
