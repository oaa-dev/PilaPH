<?php

namespace Database\Factories;

use App\Models\Organization;
use App\Models\Service;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Service>
 */
class ServiceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $start = fake()->dateTimeBetween('now', '+1 month');

        return [
            'organization_id' => Organization::factory(),
            'name' => fake()->words(3, true),
            'code' => fake()->unique()->bothify('SVC-###??'),
            'description' => fake()->optional(0.8)->paragraph(),
            'icon' => fake()->randomElement(['fa-file', 'fa-id-card', 'fa-certificate', 'fa-clipboard', 'fa-stamp']),
            'color' => fake()->hexColor(),
            'category' => fake()->optional(0.7)->randomElement(['Permits', 'Certificates', 'Clearances', 'Registration', 'Assistance']),
            'requirements' => fake()->optional(0.6)->randomElement([
                json_encode(['Valid ID', 'Proof of Residency', '2x2 Photo']),
                json_encode(['Barangay Clearance', 'Cedula', 'Birth Certificate']),
            ]),
            'eligibility' => fake()->optional(0.5)->randomElement([
                json_encode(['Must be 18 years or older', 'Must be a resident']),
                json_encode(['Must be a registered voter', 'No pending cases']),
            ]),
            'is_multi_step' => fake()->boolean(30),
            'sort_order' => fake()->numberBetween(0, 20),
            'is_active' => fake()->boolean(90),
            'start_at' => $start,
            'end_at' => fake()->dateTimeBetween($start, '+6 months'),
        ];
    }
}
