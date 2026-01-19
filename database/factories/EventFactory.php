<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Event;
use App\Models\User;
/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Event>
 */
class EventFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            //
             'title' => $this->faker->sentence(3),
            'location' => $this->faker->city(),
            'event_date' => $this->faker->dateTimeBetween('+5 days', '+2 months'),
            'description' => $this->faker->sentence(10),
            'user_id' => User::where('role', 'organizer')->inRandomOrder()->first()->id,
        ];
    }
}
