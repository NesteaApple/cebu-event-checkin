<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Http\Requests\Staff\SaveEventRequest;
use App\Models\AuditLog;
use App\Models\Event;
use App\Models\Registration;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class EventController extends Controller
{
    public function index(): View
    {
        $events = Event::withCount([
            'registrations as active_count' => fn ($q) => $q->whereIn('status', [
                Registration::STATUS_CONFIRMED,
                Registration::STATUS_CHECKED_IN,
            ]),
            'registrations as waitlisted_count' => fn ($q) => $q->where('status', Registration::STATUS_WAITLISTED),
        ])
            ->orderByDesc('starts_at')
            ->get();

        return view('staff.events.index', [
            'events' => $events,
        ]);
    }

    public function create(): View
    {
        $now = Carbon::now('Asia/Manila');

        return view('staff.events.form', [
            'event' => new Event([
                'status' => Event::STATUS_DRAFT,
                'capacity' => 30,
                'starts_at' => $now->copy()->setTime(18, 0),
                'ends_at' => $now->copy()->setTime(21, 0),
            ]),
            'registeredCount' => 0,
            'isEdit' => false,
        ]);
    }

    public function store(SaveEventRequest $request): RedirectResponse
    {
        $staff = Auth::guard('staff')->user();

        $event = Event::create([
            'title' => trim($request->input('title')),
            'code_prefix' => $request->derivedPrefix(),
            'description' => trim($request->input('description')),
            'venue' => trim($request->input('venue')),
            'starts_at' => $request->startsAtCarbon(),
            'ends_at' => $request->endsAtCarbon(),
            'capacity' => (int) $request->input('capacity'),
            'status' => $request->input('status'),
        ]);

        AuditLog::create([
            'staff_user_id' => $staff->id,
            'action' => 'event.created',
            'target_type' => 'event',
            'target_id' => $event->id,
            'metadata' => [
                'title' => $event->title,
                'capacity' => $event->capacity,
                'status' => $event->status,
            ],
            'created_at' => Carbon::now('Asia/Manila'),
        ]);

        return redirect()
            ->route('staff.events.index')
            ->with('success', "Event \"{$event->title}\" created ({$event->status}).");
    }

    public function edit(Event $event): View
    {
        return view('staff.events.form', [
            'event' => $event,
            'registeredCount' => $event->activeCount(),
            'isEdit' => true,
        ]);
    }

    public function update(SaveEventRequest $request, Event $event): RedirectResponse
    {
        $staff = Auth::guard('staff')->user();
        $oldStatus = $event->status;

        $event->update([
            'title' => trim($request->input('title')),
            'code_prefix' => $request->derivedPrefix(),
            'description' => trim($request->input('description')),
            'venue' => trim($request->input('venue')),
            'starts_at' => $request->startsAtCarbon(),
            'ends_at' => $request->endsAtCarbon(),
            'capacity' => (int) $request->input('capacity'),
            'status' => $request->input('status'),
        ]);

        AuditLog::create([
            'staff_user_id' => $staff->id,
            'action' => 'event.updated',
            'target_type' => 'event',
            'target_id' => $event->id,
            'metadata' => [
                'title' => $event->title,
                'capacity' => $event->capacity,
                'old_status' => $oldStatus,
                'new_status' => $event->status,
            ],
            'created_at' => Carbon::now('Asia/Manila'),
        ]);

        return redirect()
            ->route('staff.events.index')
            ->with('success', "Event \"{$event->title}\" updated.");
    }

    public function updateStatus(Request $request, Event $event): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in([
                Event::STATUS_DRAFT,
                Event::STATUS_PUBLISHED,
                Event::STATUS_CLOSED,
            ])],
        ]);

        $staff = Auth::guard('staff')->user();
        $oldStatus = $event->status;
        $event->update(['status' => $validated['status']]);

        AuditLog::create([
            'staff_user_id' => $staff->id,
            'action' => 'event.status_changed',
            'target_type' => 'event',
            'target_id' => $event->id,
            'metadata' => [
                'title' => $event->title,
                'from' => $oldStatus,
                'to' => $event->status,
            ],
            'created_at' => Carbon::now('Asia/Manila'),
        ]);

        return back()->with('success', "Event \"{$event->title}\" status changed to ".ucfirst($event->status).'.');
    }
}
