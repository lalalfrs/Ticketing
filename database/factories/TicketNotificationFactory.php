<?php

namespace Database\Factories;

use App\Models\Ticket;
use App\Models\TicketNotification;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<TicketNotification>
 */
class TicketNotificationFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'ticket_id' => Ticket::factory(),
            'sent_by' => User::factory(),
            'message' => fake()->sentence(8),
            'sent_at' => now(),
        ];
    }
}
