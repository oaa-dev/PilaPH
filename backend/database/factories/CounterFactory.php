<?php

namespace Database\Factories;

use App\Models\Counter;
use App\Models\Organization;
use App\Models\Service;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Counter>
 */
class CounterFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'organization_id' => Organization::factory(),
            'name' => 'Counter ' . fake()->unique()->numberBetween(1, 50),
            'service_id' => fake()->optional(0.7)->passthrough(Service::factory()),
            'is_active' => fake()->boolean()
        ];
    }
}
