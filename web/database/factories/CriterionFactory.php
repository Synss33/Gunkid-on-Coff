<?php

namespace Database\Factories;

use App\Models\Criterion;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Criterion>
 */
class CriterionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'code' => fake()->unique()->randomElement(['C1', 'C2', 'C3', 'C4', 'C5']),
            'name' => 'Kriteria uji',
            'type' => 'benefit',
            'unit' => 'Skala 1–5',
        ];
    }
}
