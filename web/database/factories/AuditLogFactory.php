<?php

namespace Database\Factories;

use App\Models\AuditLog;
use App\Models\CoffeeShop;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AuditLog>
 */
class AuditLogFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'action' => 'test.created',
            'auditable_type' => CoffeeShop::class,
            'auditable_id' => CoffeeShop::factory(),
            'new_values' => ['name' => 'Data sintetis'],
        ];
    }
}
