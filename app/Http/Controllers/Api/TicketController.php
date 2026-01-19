<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\Ticket;
use App\Trait\ApiResponse;

class TicketController extends Controller
{
    //
        use ApiResponse;

    /**
     * Store a newly created ticket for an event
     * POST /api/v1/events/{event}/tickets
     * Organizer only
     */
    public function store(Request $request, Event $event)
    {
        // ✅ Ensure the logged-in organizer owns the event
        if ($event->user_id !== auth()->id()) {
            return $this->error('Unauthorized action', 403);
        }

        // ✅ Validation
        $request->validate([
            'type'     => 'required|string|max:100',
            'price'    => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:1',
        ]);

        // ✅ Create ticket
        $ticket = Ticket::create([
            'event_id' => $event->id,
            'type'     => $request->type,
            'price'    => $request->price,
            'quantity' => $request->quantity,
        ]);

        return $this->success($ticket, 'Ticket created successfully', 201);
    }

    /**
     * Update the specified ticket
     * PUT /api/v1/tickets/{ticket}
     * Organizer only
     */
    public function update(Request $request, Ticket $ticket)
    {
        // ✅ Organizer authorization via event
        if ($ticket->event->user_id !== auth()->id()) {
            return $this->error('Unauthorized action', 403);
        }

        // ✅ Validation (partial update allowed)
        $request->validate([
            'type'     => 'sometimes|required|string|max:100',
            'price'    => 'sometimes|required|numeric|min:0',
            'quantity' => 'sometimes|required|integer|min:1',
        ]);

        // ✅ Safe update (prevents NULL issues)
        $ticket->update(
            $request->only([
                'type',
                'price',
                'quantity'
            ])
        );

        return $this->success($ticket, 'Ticket updated successfully');
    }

    /**
     * Remove the specified ticket
     * DELETE /api/v1/tickets/{ticket}
     * Organizer only
     */
    public function destroy(Ticket $ticket)
    {
        // ✅ Organizer authorization via event
        if ($ticket->event->user_id !== auth()->id()) {
            return $this->error('Unauthorized action', 403);
        }

        $ticket->delete();

        return $this->success(null, 'Ticket deleted successfully');
    }
}
