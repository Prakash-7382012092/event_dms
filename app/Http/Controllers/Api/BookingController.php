<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Ticket;
use Illuminate\Http\Request;
use App\Trait\ApiResponse;
use App\Notifications\BookingConfirmedNotification;

class BookingController extends Controller
{
    use ApiResponse;

    /**
     * Book a ticket (Customer)
     * POST /api/v1/tickets/{ticket}/bookings
     */
    public function store(Ticket $ticket, Request $request)
    {
        // Check ticket availability
        if ($ticket->quantity <= 0) {
            return $this->error('Ticket sold out', 400);
        }

        // Create booking
        $booking = Booking::create([
            'user_id'   => auth()->id(),
            'ticket_id' => $ticket->id,
            'quantity'  => $request->quantity,
            'status'   => 'pending'
        ]);

        // Reduce ticket quantity
        $ticket->decrement('quantity');
        $booking->user->notify(new BookingConfirmedNotification($booking));

        return $this->success($booking, 'Ticket booked successfully', 201);
    }

    /**
     * List customer bookings
     * GET /api/v1/bookings
     */
    public function index()
    {
        $bookings = Booking::with(['ticket.event', 'payment'])
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return $this->success($bookings, 'Bookings fetched');
    }

    /**
     * Cancel booking
     * PUT /api/v1/bookings/{booking}/cancel
     */
    public function cancel(Booking $booking)
    {
        // Ensure customer owns the booking
        if ($booking->user_id !== auth()->id()) {
            return $this->error('Unauthorized action', 403);
        }

        if ($booking->status === 'cancelled') {
            return $this->error('Booking already cancelled', 400);
        }

        $booking->update(['status' => 'cancelled']);

        // Restore ticket quantity
        $booking->ticket->increment('quantity');

        return $this->success($booking, 'Booking cancelled successfully');
    }
}
