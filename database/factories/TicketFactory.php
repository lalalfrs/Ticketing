<?php

namespace Database\Factories;

use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Ticket>
 */
class TicketFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'ticket_code' => 'TKT-'.str_pad((string) fake()->unique()->numberBetween(1, 9999), 4, '0', STR_PAD_LEFT),
            'title' => fake()->sentence(4),
            'description' => fake()->paragraph(),
            'progress_note' => 'Sedang dalam pemeriksaan tim.',
            'status' => Ticket::STATUS_IN_PROGRESS,
            'completed_at' => null,
        ];
    }

    public function completed(): static
    {
        return $this->state(fn (): array => [
            'status' => Ticket::STATUS_SELESAI,
            'completed_at' => now(),
        ]);
    }
}
