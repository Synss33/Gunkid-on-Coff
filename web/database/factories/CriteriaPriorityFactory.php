<?php

namespace Database\Factories;

use App\Models\CriteriaPriority;
use App\Models\Criterion;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CriteriaPriority>
 */
class CriteriaPriorityFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'version' => 1,
            'criterion_id' => Criterion::factory(),
            'position' => 1,
            'is_default' => false,
        ];
    }
}
