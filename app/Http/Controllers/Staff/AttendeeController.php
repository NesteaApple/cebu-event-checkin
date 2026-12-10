<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Mail\WaitlistPromotedMail;
use App\Models\Event;
use App\Models\Registration;
use App\Services\RegistrationLifecycleService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AttendeeController extends Controller
{
    public function __construct(
        private readonly RegistrationLifecycleService $lifecycle,
    ) {}

    public function redirectToDefault(): RedirectResponse
    {
        $now = now('Asia/Manila');

        $defaultEvent = Event::where('ends_at', '>=', $now)
            ->orderByRaw("CASE WHEN status = 'published' THEN 0 ELSE 1 END")
            ->orderBy('starts_at')
            ->first()
            ?? Event::orderByDesc('starts_at')->first();

        abort_if(! $defaultEvent, 404, 'No events found.');

        return redirect()->route('staff.attendees.index', $defaultEvent);
    }

    public function index(Request $request, Event $event): View
    {
        $search = trim((string) $request->input('q', ''));
        $events = Event::orderBy('starts_at')->get();

        $query = $event->registrations()
            ->with(['checkedInByStaff', 'undoneByStaff'])
            ->orderByRaw("CASE status WHEN 'checked_in' THEN 0 WHEN 'confirmed' THEN 1 WHEN 'waitlisted' THEN 2 ELSE 3 END")
            ->orderBy('registered_at')
            ->orderBy('id');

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

        $waitlistedTotal = $event->registrations()
            ->where('status', Registration::STATUS_WAITLISTED)
            ->count();

        $cancelledTotal = $event->registrations()
            ->where('status', Registration::STATUS_CANCELLED)
            ->count();

        $nextWaitlisted = $event->registrations()
            ->where('status', Registration::STATUS_WAITLISTED)
            ->orderBy('registered_at')
            ->orderBy('id')
            ->first();

        return view('staff.attendees', [
            'event' => $event,
            'events' => $events,
            'registrations' => $registrations,
            'search' => $search,
            'registeredTotal' => $registeredTotal,
            'checkedInTotal' => $checkedInTotal,
            'waitlistedTotal' => $waitlistedTotal,
            'cancelledTotal' => $cancelledTotal,
            'spotsLeft' => max(0, $event->capacity - $registeredTotal),
            'nextWaitlisted' => $nextWaitlisted,
        ]);
    }

    public function promoteWaitlist(Event $event): RedirectResponse
    {
        $staff = Auth::guard('staff')->user();
        $promoted = $this->lifecycle->promoteNextWaitlisted($event, $staff);

        try {
            Mail::to($promoted->email)->send(new WaitlistPromotedMail($promoted));
        } catch (\Throwable $e) {
            Log::warning('Failed to send waitlist promotion email', [
                'registration_id' => $promoted->id,
                'error' => $e->getMessage(),
            ]);
        }

        return redirect()
            ->route('staff.attendees.index', $event)
            ->with('success', "Promoted {$promoted->full_name} ({$promoted->ticket_code}) from the waitlist to Confirmed!");
    }

    public function cancel(Registration $registration): RedirectResponse
    {
        $staff = Auth::guard('staff')->user();
        $this->lifecycle->cancel($registration, $staff);

        return redirect()
            ->route('staff.attendees.index', $registration->event_id)
            ->with('success', "Cancelled registration for {$registration->full_name}.");
    }

    public function undoCheckIn(Registration $registration): RedirectResponse
    {
        $staff = Auth::guard('staff')->user();
        $this->lifecycle->undoCheckIn($registration, $staff);

        return redirect()
            ->route('staff.attendees.index', $registration->event_id)
            ->with('success', "Check-in undone for {$registration->full_name}. Their ticket can now be checked in again.");
    }

    public function exportCsv(Event $event): StreamedResponse
    {
        $filename = Str::slug($event->title).'-attendees-'.now('Asia/Manila')->format('Ymd-His').'.csv';

        $registrations = $event->registrations()
            ->with(['checkedInByStaff', 'undoneByStaff'])
            ->orderBy('registered_at')
            ->orderBy('id')
            ->get();

        return response()->streamDownload(function () use ($registrations) {
            $out = fopen('php://output', 'w');
            // UTF-8 BOM so Microsoft Excel opens names/symbols cleanly
            fwrite($out, "\xEF\xBB\xBF");

            fputcsv($out, [
                'Full Name',
                'Email',
                'Mobile',
                'Ticket Code',
                'Status',
                'Registered At (PHT)',
                'Checked In At (PHT)',
                'Cancelled At (PHT)',
                'Undone At (PHT)',
                'Undone By',
            ]);

            foreach ($registrations as $reg) {
                fputcsv($out, [
                    $this->safeCsvCell($reg->full_name),
                    $this->safeCsvCell($reg->email),
                    $this->safeCsvCell($reg->mobile),
                    $this->safeCsvCell($reg->ticket_code),
                    $reg->status,
                    $reg->formattedRegisteredTime(),
                    $reg->formattedCheckedInTime() ?? '',
                    $reg->cancelled_at?->timezone('Asia/Manila')->format('M j, Y · g:i A') ?? '',
                    $reg->undone_at?->timezone('Asia/Manila')->format('M j, Y · g:i A') ?? '',
                    $this->safeCsvCell($reg->undoneByStaff?->name ?? ''),
                ]);
            }

            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function safeCsvCell(string $value): string
    {
        if ($value !== '' && in_array($value[0], ['=', '+', '-', '@'], true)) {
            return "'".$value;
        }

        return $value;
    }
}
