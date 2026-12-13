<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Business>
 */
class BusinessFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name'        => fake()->company(),
            'description' => fake()->sentence(),
            'city'        => 'Bacolod',
            'province'    => 'Negros Occidental',
            'zip_code'    => '6100',
            'country'     => 'Phillipines',
        ];
    }
}
