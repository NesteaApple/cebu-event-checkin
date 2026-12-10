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
     * Concurrency protection (Level 3):
     * - PostgreSQL / MySQL: DB::transaction() + SELECT ... FOR UPDATE on the parent event row.
     * - SQLite: serialized BEGIN IMMEDIATE transaction with busy_timeout so two concurrent writers
     *   cannot both read "1 spot left" and overbook capacity.
     *
     * @throws ValidationException
     */
    public function register(Event $event, array $data, bool $allowWaitlist = false): Registration
    {
        $email = strtolower(trim($data['email']));
        $fullName = trim($data['full_name']);
        $mobile = preg_replace('/\s+/', '', trim($data['mobile']));

        $work = function () use ($event, $fullName, $email, $mobile, $allowWaitlist): Registration {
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
        };

        try {
            return $this->runSerializedTransaction($work);
        } catch (QueryException $e) {
            if (str_contains(strtolower($e->getMessage()), 'unique')) {
                throw ValidationException::withMessages([
                    'email' => 'This email is already registered for this event. Use "Find My Ticket" to view your ticket.',
                ]);
            }

            throw $e;
        }
    }

    private function runSerializedTransaction(\Closure $callback): Registration
    {
        $connection = DB::connection();

        // On SQLite outside an already-open transaction (e.g. live concurrent HTTP requests),
        // use BEGIN IMMEDIATE so the write lock is acquired BEFORE reading activeCount.
        if ($connection->getDriverName() === 'sqlite' && $connection->transactionLevel() === 0) {
            $pdo = $connection->getPdo();
            $pdo->exec('PRAGMA busy_timeout = 5000');

            $attempts = 0;
            while (true) {
                $attempts++;
                try {
                    $pdo->exec('BEGIN IMMEDIATE');
                    try {
                        $result = $callback();
                        $pdo->exec('COMMIT');

                        return $result;
                    } catch (\Throwable $e) {
                        if ($pdo->inTransaction()) {
                            $pdo->exec('ROLLBACK');
                        }
                        throw $e;
                    }
                } catch (\PDOException $e) {
                    if ($attempts < 5 && str_contains(strtolower($e->getMessage()), 'locked')) {
                        usleep(50_000 * $attempts);

                        continue;
                    }
                    throw $e;
                }
            }
        }

        return DB::transaction($callback, 3);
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
