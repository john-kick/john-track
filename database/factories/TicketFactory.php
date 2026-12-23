<?php

namespace Database\Factories;

use App\Models\Ticket;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Ticket>
 */
class TicketFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'summary' => fake()->sentence(5),
            'description' => fake()->optional()->sentences(3, true),
            'status' => fake()->randomElement(Ticket::STATES),
            'gh_pr' => fake()->optional()->url(),
            'position' => fake()->numberBetween(0, 100),
        ];
    }
}
