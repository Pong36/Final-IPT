<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Registration>
 */
class RegistrationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
{
    return [
        'attendee_name' => fake()->name(),
        'attendee_email' => fake()->safeEmail(),
        'status' => fake()->randomElement(['confirmed', 'pending', 'cancelled']),
        'notes' => fake()->optional()->sentence(),
        'workshop_id' => \App\Models\Workshop::factory(),
    ];
}

}
