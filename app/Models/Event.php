<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Event extends Model
{
    public const STATUS_DRAFT = 'draft';

    public const STATUS_PUBLISHED = 'published';

    public const STATUS_CLOSED = 'closed';

    protected $fillable = [
        'title',
        'code_prefix',
        'description',
        'venue',
        'starts_at',
        'ends_at',
        'capacity',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'capacity' => 'integer',
        ];
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(Registration::class);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_PUBLISHED);
    }

    public function scopeUpcoming(Builder $query): Builder
    {
        $now = Carbon::now('Asia/Manila');

        return $query->where('ends_at', '>=', $now);
    }

    /**
     * Capacity counts registrations with status Confirmed or Checked in.
     * Waitlisted and Cancelled do NOT count.
     */
    public function activeCount(): int
    {
        return $this->registrations()
            ->whereIn('status', [
                Registration::STATUS_CONFIRMED,
                Registration::STATUS_CHECKED_IN,
            ])
            ->count();
    }

    public function checkedInCount(): int
    {
        return $this->registrations()
            ->where('status', Registration::STATUS_CHECKED_IN)
            ->count();
    }

    public function spotsLeft(): int
    {
        return max(0, $this->capacity - $this->activeCount());
    }

    public function isFull(): bool
    {
        return $this->spotsLeft() === 0;
    }

    public function hasEnded(): bool
    {
        return $this->ends_at->timezone('Asia/Manila')->lt(Carbon::now('Asia/Manila'));
    }

    public function hasStarted(): bool
    {
        return $this->starts_at->timezone('Asia/Manila')->lte(Carbon::now('Asia/Manila'));
    }

    public function isEventDay(): bool
    {
        return $this->starts_at
            ->timezone('Asia/Manila')
            ->isSameDay(Carbon::now('Asia/Manila'));
    }

    public function canAcceptRegistrations(): bool
    {
        return $this->status === self::STATUS_PUBLISHED
            && ! $this->hasEnded()
            && ! $this->isFull();
    }

    public function formattedDate(): string
    {
        return $this->starts_at->timezone('Asia/Manila')->format('M j, Y');
    }

    public function formattedTimeRange(): string
    {
        $start = $this->starts_at->timezone('Asia/Manila')->format('g:i A');
        $end = $this->ends_at->timezone('Asia/Manila')->format('g:i A');

        return "{$start} – {$end} PHT";
    }
}
