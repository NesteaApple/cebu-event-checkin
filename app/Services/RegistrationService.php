<?php

namespace App\Services;

use App\Models\Event;
use App\Models\Registration;
use Carbon\Carbon;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class RegistrationService
{
    public function __construct(
        private readonly TicketCodeService $ticketCodes,
    ) {}

    /**
     * Register an attendee for an event with server-side capacity and duplicate checks.
     *
     * @throws ValidationException
     */
    public function register(Event $event, array $data, bool $allowWaitlist = false): Registration
    {
        $email = strtolower(trim($data['email']));
        $fullName = trim($data['full_name']);
        $mobile = preg_replace('/\s+/', '', trim($data['mobile']));

        try {
            return DB::transaction(function () use ($event, $fullName, $email, $mobile, $allowWaitlist) {
                $lockedEvent = $this->lockEventRow($event->id);

                if (! $lockedEvent || $lockedEvent->status !== Event::STATUS_PUBLISHED) {
                    throw ValidationException::withMessages([
                        'event' => 'This event is not open for registration.',
                    ]);
                }

                if ($lockedEvent->hasEnded()) {
                    throw ValidationException::withMessages([
                        'event' => 'This event has already ended.',
                    ]);
                }

                $duplicateExists = Registration::where('event_id', $lockedEvent->id)
                    ->where('email', $email)
                    ->where('status', '!=', Registration::STATUS_CANCELLED)
                    ->exists();

                if ($duplicateExists) {
                    throw ValidationException::withMessages([
                        'email' => 'This email is already registered for this event. Use "Find My Ticket" to view your ticket.',
                    ]);
                }

                $activeCount = Registration::where('event_id', $lockedEvent->id)
                    ->whereIn('status', [
                        Registration::STATUS_CONFIRMED,
                        Registration::STATUS_CHECKED_IN,
                    ])
                    ->count();

                $status = Registration::STATUS_CONFIRMED;

                if ($activeCount >= $lockedEvent->capacity) {
                    if (! $allowWaitlist) {
                        throw ValidationException::withMessages([
                            'event' => 'Sorry, this event is already full.',
                        ]);
                    }

                    $status = Registration::STATUS_WAITLISTED;
                }

                return Registration::create([
                    'event_id' => $lockedEvent->id,
                    'full_name' => $fullName,
                    'email' => $email,
                    'mobile' => $mobile,
                    'ticket_code' => $this->ticketCodes->generateForEvent($lockedEvent),
                    'status' => $status,
                    'registered_at' => Carbon::now('Asia/Manila'),
                ]);
            }, 3);
        } catch (QueryException $e) {
            // Partial unique index safety net for simultaneous duplicate email submissions.
            if (str_contains(strtolower($e->getMessage()), 'unique')) {
                throw ValidationException::withMessages([
                    'email' => 'This email is already registered for this event. Use "Find My Ticket" to view your ticket.',
                ]);
            }

            throw $e;
        }
    }

    private function lockEventRow(int $eventId): ?Event
    {
        $query = Event::whereKey($eventId);

        if (in_array(DB::getDriverName(), ['pgsql', 'mysql', 'mariadb'], true)) {
            $query->lockForUpdate();
        }

        return $query->first();
    }
}
