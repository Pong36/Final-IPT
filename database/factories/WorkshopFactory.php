<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Workshop>
 */
class WorkshopFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
   public function definition(): array
{
    return [
        'title' => fake()->sentence(3),
        'description' => fake()->paragraph(3),
        'date' => fake()->dateTimeBetween('now', '+2 months'),
        'capacity' => fake()->numberBetween(10, 50),
        'instructor_id' => \App\Models\Instructor::factory(),
    ];
}

}
