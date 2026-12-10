<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\Event;
use App\Models\Registration;
use App\Models\StaffUser;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class RegistrationLifecycleService
{
    /**
     * Cancel a confirmed or waitlisted registration.
     * Checked-in registrations cannot be cancelled.
     *
     * @throws ValidationException
     */
    public function cancel(Registration $registration, ?StaffUser $staff = null): Registration
    {
        return DB::transaction(function () use ($registration, $staff): Registration {
            $fresh = Registration::whereKey($registration->id)->firstOrFail();

            if ($fresh->isCheckedIn()) {
                throw ValidationException::withMessages([
                    'registration' => 'Checked-in registrations cannot be cancelled.',
                ]);
            }

            if ($fresh->isCancelled()) {
                throw ValidationException::withMessages([
                    'registration' => 'This registration is already cancelled.',
                ]);
            }

            $now = Carbon::now('Asia/Manila');
            $previousStatus = $fresh->status;

            $fresh->update([
                'status' => Registration::STATUS_CANCELLED,
                'cancelled_at' => $now,
            ]);

            AuditLog::create([
                'staff_user_id' => $staff?->id,
                'action' => 'registration.cancelled',
                'target_type' => 'registration',
                'target_id' => $fresh->id,
                'metadata' => [
                    'event_id' => $fresh->event_id,
                    'ticket_code' => $fresh->ticket_code,
                    'attendee_name' => $fresh->full_name,
                    'previous_status' => $previousStatus,
                    'cancelled_by' => $staff ? $staff->username : 'attendee',
                ],
                'created_at' => $now,
            ]);

            return $fresh->refresh();
        });
    }

    /**
     * Promote the first person (FIFO) on the event waitlist to confirmed.
     *
     * @throws ValidationException
     */
    public function promoteNextWaitlisted(Event $event, StaffUser $staff): Registration
    {
        return DB::transaction(function () use ($event, $staff): Registration {
            $query = Event::whereKey($event->id);
            if (in_array(DB::getDriverName(), ['pgsql', 'mysql', 'mariadb'], true)) {
                $query->lockForUpdate();
            }
            $lockedEvent = $query->firstOrFail();

            $activeCount = Registration::where('event_id', $lockedEvent->id)
                ->whereIn('status', [Registration::STATUS_CONFIRMED, Registration::STATUS_CHECKED_IN])
                ->count();

            if ($activeCount >= $lockedEvent->capacity) {
                throw ValidationException::withMessages([
                    'waitlist' => 'No open spots available. Cancel a confirmed ticket or raise capacity first.',
                ]);
            }

            $next = Registration::where('event_id', $lockedEvent->id)
                ->where('status', Registration::STATUS_WAITLISTED)
                ->orderBy('registered_at')
                ->orderBy('id')
                ->first();

            if (! $next) {
                throw ValidationException::withMessages([
                    'waitlist' => 'There are no waitlisted attendees to promote.',
                ]);
            }

            $now = Carbon::now('Asia/Manila');

            $next->update([
                'status' => Registration::STATUS_CONFIRMED,
            ]);

            AuditLog::create([
                'staff_user_id' => $staff->id,
                'action' => 'waitlist.promoted',
                'target_type' => 'registration',
                'target_id' => $next->id,
                'metadata' => [
                    'event_id' => $lockedEvent->id,
                    'ticket_code' => $next->ticket_code,
                    'attendee_name' => $next->full_name,
                ],
                'created_at' => $now,
            ]);

            return $next->refresh();
        });
    }

    /**
     * Undo a mistaken check-in, reverting the ticket to Confirmed and recording who/when.
     *
     * @throws ValidationException
     */
    public function undoCheckIn(Registration $registration, StaffUser $staff): Registration
    {
        return DB::transaction(function () use ($registration, $staff): Registration {
            $fresh = Registration::whereKey($registration->id)->firstOrFail();

            if (! $fresh->isCheckedIn()) {
                throw ValidationException::withMessages([
                    'registration' => 'Only checked-in registrations can have their check-in undone.',
                ]);
            }

            $now = Carbon::now('Asia/Manila');
            $previousCheckedInAt = $fresh->formattedCheckedInTime();

            $fresh->update([
                'status' => Registration::STATUS_CONFIRMED,
                'checked_in_at' => null,
                'checked_in_by' => null,
                'undone_at' => $now,
                'undone_by' => $staff->id,
            ]);

            AuditLog::create([
                'staff_user_id' => $staff->id,
                'action' => 'checkin.undone',
                'target_type' => 'registration',
                'target_id' => $fresh->id,
                'metadata' => [
                    'event_id' => $fresh->event_id,
                    'ticket_code' => $fresh->ticket_code,
                    'attendee_name' => $fresh->full_name,
                    'previous_checked_in_at' => $previousCheckedInAt,
                    'undone_by_name' => $staff->name,
                ],
                'created_at' => $now,
            ]);

            return $fresh->refresh();
        });
    }
}
