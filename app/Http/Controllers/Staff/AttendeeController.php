<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Registration;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AttendeeController extends Controller
{
    public function redirectToDefault(): RedirectResponse
    {
        $defaultEvent = Event::orderByRaw("CASE WHEN status = 'published' THEN 0 ELSE 1 END")
            ->orderBy('starts_at')
            ->first();

        abort_if(! $defaultEvent, 404, 'No events found.');

        return redirect()->route('staff.attendees.index', $defaultEvent);
    }

    public function index(Request $request, Event $event): View
    {
        $search = trim((string) $request->input('q', ''));
        $events = Event::orderBy('starts_at')->get();

        $query = $event->registrations()
            ->with('checkedInByStaff')
            ->orderByDesc('registered_at')
            ->orderByDesc('id');

        if ($search !== '') {
            $like = '%'.str_replace(['%', '_'], ['\\%', '\\_'], $search).'%';
            $query->where(function ($q) use ($like) {
                $q->where('full_name', 'like', $like)
                    ->orWhere('ticket_code', 'like', $like);
            });
        }

        $registrations = $query->get();

        $registeredTotal = $event->registrations()
            ->whereIn('status', [Registration::STATUS_CONFIRMED, Registration::STATUS_CHECKED_IN])
            ->count();

        $checkedInTotal = $event->registrations()
            ->where('status', Registration::STATUS_CHECKED_IN)
            ->count();

        return view('staff.attendees', [
            'event' => $event,
            'events' => $events,
            'registrations' => $registrations,
            'search' => $search,
            'registeredTotal' => $registeredTotal,
            'checkedInTotal' => $checkedInTotal,
            'spotsLeft' => max(0, $event->capacity - $registeredTotal),
        ]);
    }
}
