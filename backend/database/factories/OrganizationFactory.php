<?php

namespace Database\Factories;

use App\Models\Organization;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Organization>
 */
class OrganizationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->company(),
            'slug' => fake()->unique()->slug(),
            'address' => fake()->address(),
            'type' => 'type '. fake()->unique()->numberBetween(0, 100),
            'city' => fake()->city(),
            'province' => fake()->state(),
            'region' => fake()->state(),
            'email' => fake()->unique()->email(),
            'contact_number' => fake()->phoneNumber(),
            'logo_url' => fake()->imageUrl(200, 200, 'business'),
            'timezone' => fake()->timezone(),
            'operating_hours' => json_encode([
                'open' => '08:00',
                'close' => '17:00',
            ]),
            'settings' => json_encode([
                'currency' => 'PHP',
                'language' => 'en',
            ]),
            'is_active' => fake()->boolean(90),
        ];
    }
}
