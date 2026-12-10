<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Registration extends Model
{
    public const STATUS_CONFIRMED = 'confirmed';

    public const STATUS_CHECKED_IN = 'checked_in';

    public const STATUS_WAITLISTED = 'waitlisted';

    public const STATUS_CANCELLED = 'cancelled';

    protected $fillable = [
        'event_id',
        'full_name',
        'email',
        'mobile',
        'ticket_code',
        'status',
        'registered_at',
        'checked_in_at',
        'checked_in_by',
        'undone_at',
        'undone_by',
        'cancelled_at',
    ];

    protected function casts(): array
    {
        return [
            'registered_at' => 'datetime',
            'checked_in_at' => 'datetime',
            'undone_at' => 'datetime',
            'cancelled_at' => 'datetime',
        ];
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function checkedInByStaff(): BelongsTo
    {
        return $this->belongsTo(StaffUser::class, 'checked_in_by');
    }

    public function undoneByStaff(): BelongsTo
    {
        return $this->belongsTo(StaffUser::class, 'undone_by');
    }

    public function isConfirmed(): bool
    {
        return $this->status === self::STATUS_CONFIRMED;
    }

    public function isCheckedIn(): bool
    {
        return $this->status === self::STATUS_CHECKED_IN;
    }

    public function isWaitlisted(): bool
    {
        return $this->status === self::STATUS_WAITLISTED;
    }

    public function isCancelled(): bool
    {
        return $this->status === self::STATUS_CANCELLED;
    }

    public function hasActiveQr(): bool
    {
        return in_array($this->status, [self::STATUS_CONFIRMED, self::STATUS_CHECKED_IN], true);
    }

    public function waitlistPosition(): ?int
    {
        if (! $this->isWaitlisted()) {
            return null;
        }

        return static::where('event_id', $this->event_id)
            ->where('status', self::STATUS_WAITLISTED)
            ->where(function ($query) {
                $query->where('registered_at', '<', $this->registered_at)
                    ->orWhere(function ($q) {
                        $q->where('registered_at', '=', $this->registered_at)
                            ->where('id', '<=', $this->id);
                    });
            })
            ->count();
    }

    public function formattedCheckedInTime(): ?string
    {
        return $this->checked_in_at?->timezone('Asia/Manila')->format('M j, Y · g:i A');
    }

    public function formattedRegisteredTime(): string
    {
        return $this->registered_at->timezone('Asia/Manila')->format('M j, Y · g:i A');
    }
}
