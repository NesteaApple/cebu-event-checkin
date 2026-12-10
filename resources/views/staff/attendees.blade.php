@extends('layouts.staff')

@section('title', 'Attendees · ' . $event->title)

@section('content')
    <div class="space-y-6">
        {{-- Header & Event Switcher --}}
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-[#111330]">Attendee List</h1>
                <p class="mt-1 text-sm text-[#64678A]">
                    {{ $event->title }} · {{ $event->formattedDate() }} ({{ $event->formattedTimeRange() }})
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <select aria-label="Switch event"
                        onchange="window.location.href = this.value"
                        class="rounded-full border border-[#E4E2F2] bg-white px-4 py-2 text-sm font-bold text-[#111330] focus:outline-none focus:ring-2 focus:ring-[#4B42E8]">
                    @foreach ($events as $ev)
                        <option value="{{ route('staff.attendees.index', $ev) }}" @selected($ev->id === $event->id)>
                            {{ $ev->title }}
                        </option>
                    @endforeach
                </select>
                @if (auth('staff')->user()->isOrganizer())
                    <a href="{{ route('staff.attendees.export', $event) }}"
                       class="rounded-full bg-[#E6E3FA] px-4 py-2 text-sm font-bold text-[#080C54] hover:bg-[#D7D3F5] transition">
                        Export CSV
                    </a>
                @endif
                <a href="{{ route('staff.checkin.index', ['event_id' => $event->id]) }}"
                   class="rounded-full bg-[#4B42E8] px-4 py-2 text-sm font-bold text-white hover:bg-[#3D34D6] transition">
                    Open Check-in
                </a>
            </div>
        </div>

        {{-- Top Totals --}}
        <div class="grid gap-4 grid-cols-2 lg:grid-cols-4">
            <div class="rounded-3xl border border-[#E4E2F2] bg-white p-5 shadow-sm">
                <p class="text-[11px] font-bold uppercase tracking-wider text-[#64678A]">Registered / Capacity</p>
                <p class="mt-2 text-2xl sm:text-3xl font-extrabold text-[#111330]">
                    {{ $registeredTotal }} <span class="text-base sm:text-lg font-semibold text-[#9A9CB8]">/ {{ $event->capacity }}</span>
                </p>
            </div>

            <div class="rounded-3xl border border-[#E4E2F2] bg-white p-5 shadow-sm">
                <p class="text-[11px] font-bold uppercase tracking-wider text-[#64678A]">Checked In / Registered</p>
                <p class="mt-2 text-2xl sm:text-3xl font-extrabold text-emerald-700">
                    {{ $checkedInTotal }} <span class="text-base sm:text-lg font-semibold text-[#9A9CB8]">/ {{ $registeredTotal }}</span>
                </p>
            </div>

            <div class="rounded-3xl border border-[#E4E2F2] bg-white p-5 shadow-sm">
                <p class="text-[11px] font-bold uppercase tracking-wider text-[#64678A]">Waitlisted</p>
                <p class="mt-2 text-2xl sm:text-3xl font-extrabold text-amber-600">
                    {{ $waitlistedTotal }}
                </p>
            </div>

            <div class="rounded-3xl border border-[#E4E2F2] bg-white p-5 shadow-sm">
                <p class="text-[11px] font-bold uppercase tracking-wider text-[#64678A]">Spots Left</p>
                <p class="mt-2 text-2xl sm:text-3xl font-extrabold {{ $spotsLeft === 0 ? 'text-rose-600' : 'text-[#4B42E8]' }}">
                    {{ $spotsLeft }}
                </p>
                <p class="mt-0.5 text-xs text-[#64678A]">{{ $cancelledTotal }} cancelled</p>
            </div>
        </div>

        {{-- Waitlist Promotion Banner (Organizer Only) --}}
        @if ($nextWaitlisted && auth('staff')->user()->isOrganizer())
            <div class="rounded-3xl border border-amber-300 bg-amber-50 px-6 py-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div class="text-sm text-amber-950">
                    <p class="font-extrabold">
                        Waitlist Queue ({{ $waitlistedTotal }} waiting) — Next: {{ $nextWaitlisted->full_name }}
                    </p>
                    <p class="text-xs text-amber-800 mt-0.5">
                        @if ($spotsLeft > 0)
                            {{ $spotsLeft }} open spot(s) available! Promote #1 to a confirmed QR ticket.
                        @else
                            Event is currently full. Cancel a confirmed registration or increase capacity to promote #1.
                        @endif
                    </p>
                </div>

                <form method="POST" action="{{ route('staff.attendees.promote', $event) }}">
                    @csrf
                    <button type="submit"
                            @disabled($spotsLeft === 0)
                            class="rounded-full px-5 py-2.5 text-sm font-bold transition {{ $spotsLeft > 0 ? 'bg-amber-500 text-[#111330] hover:bg-amber-400 cursor-pointer' : 'bg-amber-200 text-amber-700 cursor-not-allowed' }}">
                        Promote #1 Waitlisted
                    </button>
                </form>
            </div>
        @endif

        {{-- Pill Search Bar --}}
        <form method="GET" action="{{ route('staff.attendees.index', $event) }}" class="flex flex-col sm:flex-row gap-2.5">
            <input type="search" name="q" value="{{ $search }}"
                   placeholder="Search by attendee name or ticket code..."
                   class="flex-1 rounded-full border border-[#E4E2F2] bg-white px-5 py-3 text-sm shadow-2xs focus:outline-none focus:ring-2 focus:ring-[#4B42E8]">
            <button type="submit"
                    class="rounded-full bg-[#080C54] px-6 py-3 text-sm font-bold text-white hover:bg-[#121870] transition cursor-pointer">
                Search
            </button>
            @if ($search !== '')
                <a href="{{ route('staff.attendees.index', $event) }}"
                   class="inline-flex items-center justify-center rounded-full border border-[#E4E2F2] bg-white px-5 py-3 text-sm font-bold text-[#64678A] hover:bg-[#F3F2FA]">
                    Clear
                </a>
            @endif
        </form>

        {{-- Attendee Table --}}
        <div class="rounded-3xl border border-[#E4E2F2] bg-white shadow-sm overflow-hidden" data-tour="attendees-table">
            @if ($registrations->isEmpty())
                <div class="p-10 text-center text-sm text-[#64678A]">
                    @if ($search !== '')
                        No attendees matched "<strong>{{ $search }}</strong>".
                    @else
                        No registrations for this event yet.
                    @endif
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-[#F0EEF9] text-sm">
                        <thead class="bg-[#FAF9FE] text-left text-[11px] font-bold uppercase tracking-wider text-[#64678A]">
                            <tr>
                                <th class="px-5 py-3.5">Name</th>
                                <th class="px-4 py-3.5">Email &amp; Mobile</th>
                                <th class="px-4 py-3.5">Ticket Code</th>
                                <th class="px-4 py-3.5">Registered At</th>
                                <th class="px-4 py-3.5">Status</th>
                                <th class="px-5 py-3.5 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#F0EEF9]">
                            @foreach ($registrations as $reg)
                                <tr class="hover:bg-[#FAF9FE] transition">
                                    <td class="px-5 py-3.5 font-bold text-[#111330] whitespace-nowrap">
                                        {{ $reg->full_name }}
                                    </td>
                                    <td class="px-4 py-3.5 text-[#4B4E6D]">
                                        <div>{{ $reg->email }}</div>
                                        <div class="text-xs text-[#64678A]">{{ $reg->mobile }}</div>
                                    </td>
                                    <td class="px-4 py-3.5 font-mono text-xs font-bold text-[#111330] whitespace-nowrap">
                                        {{ $reg->ticket_code }}
                                    </td>
                                    <td class="px-4 py-3.5 text-xs text-[#64678A] whitespace-nowrap">
                                        {{ $reg->formattedRegisteredTime() }}
                                    </td>
                                    <td class="px-4 py-3.5 whitespace-nowrap">
                                        @if ($reg->isCheckedIn())
                                            <span class="inline-flex items-center rounded-full bg-emerald-50 border border-emerald-200/70 px-3 py-0.5 text-xs font-bold text-emerald-800">
                                                ✓ Checked in
                                            </span>
                                            <div class="mt-0.5 text-[11px] text-[#64678A]">
                                                {{ $reg->formattedCheckedInTime() }}
                                            </div>
                                        @elseif ($reg->isConfirmed())
                                            <span class="inline-flex items-center rounded-full bg-[#E6E3FA] px-3 py-0.5 text-xs font-bold text-[#1E1B5E]">
                                                Confirmed
                                            </span>
                                            @if ($reg->undone_at)
                                                <div class="mt-0.5 text-[11px] text-amber-700">
                                                    Check-in undone {{ $reg->undone_at->timezone('Asia/Manila')->format('g:i A') }}
                                                    @if ($reg->undoneByStaff)
                                                        by {{ $reg->undoneByStaff->name }}
                                                    @endif
                                                </div>
                                            @endif
                                        @elseif ($reg->isWaitlisted())
                                            <span class="inline-flex items-center rounded-full bg-amber-100 px-3 py-0.5 text-xs font-bold text-amber-900">
                                                Waitlist #{{ $reg->waitlistPosition() }}
                                            </span>
                                        @else
                                            <span class="inline-flex items-center rounded-full bg-rose-50 border border-rose-200 px-3 py-0.5 text-xs font-bold text-rose-800">
                                                Cancelled
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                        @if ($reg->isCheckedIn())
                                            <form method="POST" action="{{ route('staff.registrations.undo', $reg) }}"
                                                  class="inline"
                                                  onsubmit="return confirm('Undo check-in for {{ addslashes($reg->full_name) }}?');">
                                                @csrf
                                                <button type="submit"
                                                        class="rounded-full border border-amber-300 bg-amber-50 px-3.5 py-1 text-xs font-bold text-amber-900 hover:bg-amber-100 cursor-pointer">
                                                    Undo Check-in
                                                </button>
                                            </form>
                                        @elseif (($reg->isConfirmed() || $reg->isWaitlisted()) && auth('staff')->user()->isOrganizer())
                                            <form method="POST" action="{{ route('staff.registrations.cancel', $reg) }}"
                                                  class="inline"
                                                  onsubmit="return confirm('Cancel registration for {{ addslashes($reg->full_name) }}?');">
                                                @csrf
                                                <button type="submit"
                                                        class="rounded-full border border-rose-200 bg-rose-50 px-3.5 py-1 text-xs font-bold text-rose-700 hover:bg-rose-100 cursor-pointer">
                                                    Cancel
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-xs text-[#9A9CB8]">—</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
@endsection
