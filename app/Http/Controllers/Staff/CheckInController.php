<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Services\CheckInService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CheckInController extends Controller
{
    public function __construct(
        private readonly CheckInService $checkIns,
    ) {}

    public function index(Request $request): View
    {
        $events = Event::where('status', '!=', Event::STATUS_DRAFT)
            ->orderByRaw("CASE WHEN status = 'published' THEN 0 ELSE 1 END")
            ->orderBy('starts_at')
            ->get();

        $selectedEvent = null;

        if ($request->filled('event_id')) {
            $selectedEvent = $events->firstWhere('id', (int) $request->input('event_id'));
        }

        if (! $selectedEvent) {
            $selectedEvent = $events->first(fn (Event $e) => $e->isEventDay() && $e->status === Event::STATUS_PUBLISHED)
                ?? $events->first();
        }

        $counts = $selectedEvent ? [
            'checked_in' => $selectedEvent->checkedInCount(),
            'registered' => $selectedEvent->activeCount(),
            'capacity' => $selectedEvent->capacity,
        ] : ['checked_in' => 0, 'registered' => 0, 'capacity' => 0];

        return view('staff.checkin', [
            'events' => $events,
            'selectedEvent' => $selectedEvent,
            'counts' => $counts,
            'lastResult' => $request->session()->get('checkin_result'),
        ]);
    }

    public function scan(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'event_id' => ['required', 'integer', 'exists:events,id'],
            'ticket_code' => ['required', 'string', 'max:100'],
        ], [
            'event_id.required' => 'Please select an event.',
            'ticket_code.required' => 'Please enter or scan a ticket code.',
        ]);

        $event = Event::findOrFail($validated['event_id']);
        $staff = Auth::guard('staff')->user();

        $result = $this->checkIns->checkIn($event, $validated['ticket_code'], $staff);

        if ($request->expectsJson()) {
            return response()->json($result);
        }

        return redirect()
            ->route('staff.checkin.index', ['event_id' => $event->id])
            ->with('checkin_result', $result);
    }
}
