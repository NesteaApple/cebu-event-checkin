<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Registration;
use Carbon\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $now = Carbon::now('Asia/Manila');

        $allEvents = Event::withCount([
            'registrations as confirmed_only_count' => fn ($q) => $q->where('status', Registration::STATUS_CONFIRMED),
            'registrations as checked_in_count' => fn ($q) => $q->where('status', Registration::STATUS_CHECKED_IN),
            'registrations as waitlisted_count' => fn ($q) => $q->where('status', Registration::STATUS_WAITLISTED),
            'registrations as cancelled_count' => fn ($q) => $q->where('status', Registration::STATUS_CANCELLED),
        ])
            ->orderBy('starts_at')
            ->get()
            ->map(function (Event $event) {
                $event->active_confirmed_count = $event->confirmed_only_count + $event->checked_in_count;
                $event->no_shows_count = $event->hasStarted() ? $event->confirmed_only_count : null;

                return $event;
            });

        $upcomingEvents = $allEvents->filter(fn (Event $e) => $e->ends_at->timezone('Asia/Manila')->gte($now))->values();
        $pastEvents = $allEvents->filter(fn (Event $e) => $e->ends_at->timezone('Asia/Manila')->lt($now))->sortByDesc('starts_at')->values();

        return view('staff.dashboard', [
            'upcomingEvents' => $upcomingEvents,
            'pastEvents' => $pastEvents,
        ]);
    }
}
