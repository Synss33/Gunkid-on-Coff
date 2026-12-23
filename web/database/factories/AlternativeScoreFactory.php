<?php

namespace Database\Factories;

use App\Models\AlternativeScore;
use App\Models\Criterion;
use App\Models\Observation;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AlternativeScore>
 */
class AlternativeScoreFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'observation_id' => Observation::factory(),
            'criterion_id' => Criterion::factory(),
            'value' => '3.0000',
            'source_type' => 'direct_survey',
            'evidence' => 'Bukti sintetis untuk pengujian',
            'verification_status' => 'pending',
        ];
    }
}
