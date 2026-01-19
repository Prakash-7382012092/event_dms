<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use App\Trait\ApiResponse;

class EventController extends Controller
{
    use ApiResponse;

    /**
     * Display a listing of events
     * GET /api/v1/events
     * Supports pagination, search, filter by date & location
     */
    public function index(Request $request)    {
        $cacheKey = 'events:' . md5(json_encode($request->all()));
        $events = Cache::remember($cacheKey, now()->addMinutes(10), function () use ($request) {
            return Event::query()
                ->searchByTitle($request->search)
                ->filterByDate($request->date)
                ->with('tickets')
                ->latest()
                ->paginate(10);
        });
        return $this->success($events, 'Event list fetched');
    }

    /**
     * Store a newly created event
     * POST /api/v1/events
     * Organizer only
     */
    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'location'    => 'required|string|max:255',
            'event_date'  => 'required|date',
            'description' => 'nullable|string',
        ]);

        $event = Event::create([
            'title'       => $request->title,
            'location'    => $request->location,
            'event_date'  => $request->event_date,
            'description' => $request->description,
            'user_id'     => auth()->id(), // organizer
        ]);

        return $this->success($event, 'Event created successfully', 201);
    }

    /**
     * Display a specific event with tickets
     * GET /api/v1/events/{id}
     */
    public function show(string $id)
    {
        $event = Event::with('tickets')->find($id);

        if (!$event) {
            return $this->error('Event not found', 404);
        }

        return $this->success($event, 'Event details fetched');
    }

    /**
     * Update the specified event
     * PUT /api/v1/events/{id}
     * Organizer only
     */
    public function update(Request $request, string $id)
    {
        $event = Event::find($id);

        if (!$event) {
            return $this->error('Event not found', 404);
        }

        // Authorization check (organizer only)
        if ($event->user_id !== auth()->id()) {
            return $this->error('Unauthorized action', 403);
        }

        if ($request->event_date) {
            $request->merge([
                'event_date' => \Carbon\Carbon::parse($request->event_date)->format('Y-m-d')
            ]);
        }

        $request->validate([
            'title'       => 'sometimes|string|max:255',
            'location'    => 'sometimes|string|max:255',
            'event_date'  => 'sometimes|date',
            'description' => 'nullable|string',
        ]);


        $event->update($request->only([
            'title',
            'location',
            'event_date',
            'description'
        ]));

             // ✅ CLEAR ALL EVENT CACHE
         Cache::flush();


        return $this->success($event, 'Event updated successfully');
    }

    /**
     * Remove the specified event
     * DELETE /api/v1/events/{id}
     * Organizer only
     */
    public function destroy(string $id)
    {
        $event = Event::find($id);

        if (!$event) {
            return $this->error('Event not found', 404);
        }

        // Authorization check
        if ($event->user_id !== auth()->id()) {
            return $this->error('Unauthorized action', 403);
        }

        $event->delete();

        return $this->success(null, 'Event deleted successfully');
    }
}
