<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Warehouse>
 */
class WarehouseFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'created_by_id'    => 1,
            'business_id'      => 1,
            'name'             => ucfirst(fake()->unique()->word()),
            'telephone_number' => fake()->tollFreePhoneNumber(),
            'address'          => fake()->address(),
            'city'             => 'Bacolod',
            'province'         => 'Negros Occidental',
            'zip_code'         => '6100',
        ];
    }
}
