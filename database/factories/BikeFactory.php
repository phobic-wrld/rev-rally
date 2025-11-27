<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Bike>
 */
class BikeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->word(),
            'brand' => $this->faker->company(),
            'type' => $this->faker->randomElement(['Mountain', 'Road', 'Hybrid', 'Electric']),
            'year' => $this->faker->numberBetween(2010, 2024),
            'price' => $this->faker->randomFloat(2, 100, 5000),
            'description' => $this->faker->sentence(),
        ];
    }
}
