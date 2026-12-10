<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\Event;
use App\Models\Registration;
use App\Models\StaffUser;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class CheckInService
{
    public function __construct(
        private readonly TicketCodeService $ticketCodes,
    ) {}

    /**
     * Two-step check-in:
     * 1. Does the ticket code exist and belong to this event?
     * 2. What is its status (and is today the event day)?
     *
     * @return array{
     *     outcome: string,
     *     color: string,
     *     headline: string,
     *     detail: string,
     *     attendee_name: ?string,
     *     ticket_code: string,
     *     checked_in_at: ?string,
     *     counts: array{checked_in: int, registered: int, capacity: int}
     * }
     */
    public function checkIn(Event $event, string $rawCode, StaffUser $staff): array
    {
        $code = $this->ticketCodes->normalize($rawCode);

        // Check 1: Cryptographic signature + event match
        if ($code === '' || ! $this->ticketCodes->verifySignature($event->id, $code)) {
            return $this->result(
                event: $event,
                outcome: 'invalid',
                color: 'red',
                headline: 'Invalid ticket',
                detail: 'Ticket code not found or belongs to a different event.',
                attendeeName: null,
                ticketCode: $code,
                checkedInAt: null,
            );
        }

        $registration = Registration::where('event_id', $event->id)
            ->where('ticket_code', $code)
            ->first();

        if (! $registration) {
            return $this->result(
                event: $event,
                outcome: 'invalid',
                color: 'red',
                headline: 'Invalid ticket',
                detail: 'Ticket code not found or belongs to a different event.',
                attendeeName: null,
                ticketCode: $code,
                checkedInAt: null,
            );
        }

        // Check 2: Ticket status
        if ($registration->isWaitlisted()) {
            $pos = $registration->waitlistPosition();

            return $this->result(
                event: $event,
                outcome: 'waitlisted',
                color: 'red',
                headline: 'On waitlist — not confirmed',
                detail: $pos
                    ? "{$registration->full_name} is #{$pos} on the waitlist and does not have a confirmed seat yet."
                    : "{$registration->full_name} is on the waitlist and not confirmed.",
                attendeeName: $registration->full_name,
                ticketCode: $code,
                checkedInAt: null,
            );
        }

        if ($registration->isCancelled()) {
            return $this->result(
                event: $event,
                outcome: 'cancelled',
                color: 'red',
                headline: 'Cancelled',
                detail: "This ticket for {$registration->full_name} has been cancelled.",
                attendeeName: $registration->full_name,
                ticketCode: $code,
                checkedInAt: null,
            );
        }

        if ($registration->isCheckedIn()) {
            $firstTime = $registration->formattedCheckedInTime();

            return $this->result(
                event: $event,
                outcome: 'already_checked_in',
                color: 'yellow',
                headline: 'Already checked in',
                detail: "{$registration->full_name} was first checked in at {$firstTime}.",
                attendeeName: $registration->full_name,
                ticketCode: $code,
                checkedInAt: $firstTime,
            );
        }

        // Confirmed ticket: must be on the event day (Asia/Manila)
        if (! $event->isEventDay()) {
            return $this->result(
                event: $event,
                outcome: 'wrong_day',
                color: 'red',
                headline: 'Not event day',
                detail: "Check-in is only available on the event day ({$event->formattedDate()}).",
                attendeeName: $registration->full_name,
                ticketCode: $code,
                checkedInAt: null,
            );
        }

        // Atomic conditional update prevents two concurrent scans from both succeeding.
        $now = Carbon::now('Asia/Manila');
        $updated = DB::transaction(function () use ($registration, $staff, $now): int {
            $rows = Registration::where('id', $registration->id)
                ->where('status', Registration::STATUS_CONFIRMED)
                ->update([
                    'status' => Registration::STATUS_CHECKED_IN,
                    'checked_in_at' => $now,
                    'checked_in_by' => $staff->id,
                ]);

            if ($rows === 1) {
                AuditLog::create([
                    'staff_user_id' => $staff->id,
                    'action' => 'checkin.recorded',
                    'target_type' => 'registration',
                    'target_id' => $registration->id,
                    'metadata' => [
                        'event_id' => $registration->event_id,
                        'ticket_code' => $registration->ticket_code,
                        'attendee_name' => $registration->full_name,
                    ],
                    'created_at' => $now,
                ]);
            }

            return $rows;
        });

        $registration->refresh();

        if ($updated === 1) {
            $time = $registration->formattedCheckedInTime();

            return $this->result(
                event: $event,
                outcome: 'checked_in',
                color: 'green',
                headline: 'Checked in',
                detail: "Welcome, {$registration->full_name}! Checked in at {$time}.",
                attendeeName: $registration->full_name,
                ticketCode: $code,
                checkedInAt: $time,
            );
        }

        // Lost race condition to another concurrent scanner.
        $firstTime = $registration->formattedCheckedInTime();

        return $this->result(
            event: $event,
            outcome: 'already_checked_in',
            color: 'yellow',
            headline: 'Already checked in',
            detail: "{$registration->full_name} was first checked in at {$firstTime}.",
            attendeeName: $registration->full_name,
            ticketCode: $code,
            checkedInAt: $firstTime,
        );
    }

    private function result(
        Event $event,
        string $outcome,
        string $color,
        string $headline,
        string $detail,
        ?string $attendeeName,
        string $ticketCode,
        ?string $checkedInAt,
    ): array {
        return [
            'outcome' => $outcome,
            'color' => $color,
            'headline' => $headline,
            'detail' => $detail,
            'attendee_name' => $attendeeName,
            'ticket_code' => $ticketCode,
            'checked_in_at' => $checkedInAt,
            'counts' => [
                'checked_in' => $event->checkedInCount(),
                'registered' => $event->activeCount(),
                'capacity' => $event->capacity,
            ],
        ];
    }
}
