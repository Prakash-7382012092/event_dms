<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Event;

/**
 * @extends Factory<\App\Models\Ticket>
 */
class TicketFactory extends Factory
{
    public function definition(): array
    {
        return [
            // ✅ Correct column
            'event_id' => Event::inRandomOrder()->first()->id,

            // ✅ Correct columns
            'type'     => $this->faker->randomElement(['VIP', 'Standard', 'Regular']),
            'price'    => $this->faker->numberBetween(500, 5000),
            'quantity' => $this->faker->numberBetween(50, 200),
        ];
    }
}
