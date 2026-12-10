<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Registration;
use Carbon\Carbon;
use Illuminate\View\View;

class EventPublicController extends Controller
{
    public function index(): View
    {
        $now = Carbon::now('Asia/Manila');

        $upcomingEvents = Event::published()
            ->where('ends_at', '>=', $now)
            ->withCount([
                'registrations as active_count' => fn ($q) => $q->whereIn('status', [
                    Registration::STATUS_CONFIRMED,
                    Registration::STATUS_CHECKED_IN,
                ]),
            ])
            ->orderBy('starts_at')
            ->get();

        $pastEvents = Event::published()
            ->where('ends_at', '<', $now)
            ->withCount([
                'registrations as active_count' => fn ($q) => $q->whereIn('status', [
                    Registration::STATUS_CONFIRMED,
                    Registration::STATUS_CHECKED_IN,
                ]),
            ])
            ->orderByDesc('starts_at')
            ->get();

        return view('events.index', [
            'upcomingEvents' => $upcomingEvents,
            'pastEvents' => $pastEvents,
        ]);
    }

    public function show(Event $event): View
    {
        abort_unless($event->status !== Event::STATUS_DRAFT, 404);

        $activeCount = $event->activeCount();
        $spotsLeft = max(0, $event->capacity - $activeCount);

        return view('events.show', [
            'event' => $event,
            'activeCount' => $activeCount,
            'spotsLeft' => $spotsLeft,
            'isFull' => $spotsLeft === 0,
            'hasEnded' => $event->hasEnded(),
            'isClosed' => $event->status === Event::STATUS_CLOSED,
        ]);
    }
}
