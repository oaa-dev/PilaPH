<?php

namespace Database\Factories;

use App\Models\Counter;
use App\Models\Operator;
use App\Models\Organization;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Operator>
 */
class OperatorFactory extends Factory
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
            'organization_id' => Organization::factory(),
            'role' => fake()->randomElement(['admin', 'cashier', 'clerk', 'manager', 'staff']),
            'counter_id' => Counter::factory(),
            'is_active' => fake()->boolean(90),
        ];
    }
}
