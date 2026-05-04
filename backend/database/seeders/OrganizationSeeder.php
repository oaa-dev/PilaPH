<?php

namespace Database\Seeders;

use App\Models\Counter;
use App\Models\Operator;
use App\Models\Organization;
use App\Models\Service;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class OrganizationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Organization::factory(5)->create()->each(function ($organization) {

            // Create 3-6 services per organization
            $services = Service::factory(fake()->numberBetween(3, 6))->create([
                'organization_id' => $organization->id,
            ]);

            // Create 2-5 counters per organization, assigned to random services
            $counters = Counter::factory(fake()->numberBetween(2, 5))->create([
                'organization_id' => $organization->id,
                'service_id' => fn () => $services->random()->id,
            ]);

            // Create 3-8 operators per organization
            $counters->each(function ($counter) use ($organization) {
                Operator::factory(fake()->numberBetween(1, 2))->create([
                    'organization_id' => $organization->id,
                    'counter_id' => $counter->id,
                ]);
            });
        });

    }
}
