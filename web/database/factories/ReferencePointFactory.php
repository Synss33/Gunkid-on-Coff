<?php

namespace Database\Factories;

use App\Models\ReferencePoint;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ReferencePoint>
 */
class ReferencePointFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'code' => fake()->unique()->slug(),
            'name' => 'Titik acuan uji',
            'latitude' => -7.9666800,
            'longitude' => 110.6025610,
            'purpose' => 'test_only',
            'verification_status' => 'pending',
            'is_current' => false,
        ];
    }
}
