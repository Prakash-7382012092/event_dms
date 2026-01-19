<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Event;
use App\Models\Ticket;
use App\Models\Booking;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

          // 2 Admins
        User::factory()->count(2)->admin()->create();

        // 3 Organizers
        User::factory()->count(3)->organizer()->create();

        // 10 Customers
        User::factory()->count(10)->customer()->create();

        // 5 Events (by organizers)
        Event::factory()->count(5)->create();

        // 15 Tickets (3 per event approx)
        Ticket::factory()->count(15)->create();

        // 20 Bookings (by customers)
        Booking::factory()->count(20)->create();;
    }
}
