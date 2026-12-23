<?php

namespace Database\Factories;

use App\Models\CoffeeShop;
use App\Models\Observation;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Observation>
 */
class ObservationFactory extends Factory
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
            'version' => 1,
            'rubric_version' => 'test-v1',
            'source_type' => 'direct_survey',
            'source_reference' => 'Data sintetis untuk pengujian',
            'observed_on' => now()->toDateString(),
            'observation_status' => 'draft',
            'is_current' => false,
        ];
    }
}
