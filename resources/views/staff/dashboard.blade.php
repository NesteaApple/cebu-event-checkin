@extends('layouts.staff')

@section('title', 'Dashboard · Cebu Events Staff')

@section('content')
    @php
        $totalUpcoming = $upcomingEvents->count();
        $totalConfirmed = $upcomingEvents->sum('active_confirmed_count');
        $totalCapacity = $upcomingEvents->sum('capacity');
        $totalCheckedIn = $upcomingEvents->sum('checked_in_count');
        $totalWaitlisted = $upcomingEvents->sum('waitlisted_count');
    @endphp

    <div class="space-y-8">
        {{-- Header --}}
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-[#111330]">Staff Dashboard</h1>
                <p class="mt-1 text-sm text-[#64678A]">
                    Live capacities, registrations, waitlists, check-ins, and no-shows across Cebu events.
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-2.5">
                @if (auth('staff')->user()->isOrganizer())
                    <a href="{{ route('staff.events.create') }}"
                       class="btn-lift inline-flex items-center gap-2 rounded-full bg-[#4B42E8] px-5 py-2.5 text-sm font-bold text-white hover:bg-[#3D34D6] shadow-xs">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M12 5v14M5 12h14"/></svg>
                        <span>New Event</span>
                    </a>
                @endif
                <a href="{{ route('staff.checkin.index') }}"
                   class="btn-lift inline-flex items-center gap-2 rounded-full bg-[#080C54] px-5 py-2.5 text-sm font-bold text-white hover:bg-[#121870] shadow-xs">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M3 7V5a2 2 0 0 1 2-2h2M17 3h2a2 2 0 0 1 2 2v2M21 17v2a2 2 0 0 1-2 2h-2M7 21H5a2 2 0 0 1-2-2v-2"/><path d="M9 12l2 2 4-4"/></svg>
                    <span>Open Door Check-in</span>
                </a>
            </div>
        </div>

        {{-- Executive KPI Cards --}}
        <div class="stagger-grid grid gap-4 grid-cols-2 lg:grid-cols-4">
            <div class="rounded-3xl border border-[#E4E2F2] bg-white p-5 shadow-xs">
                <div class="flex items-center justify-between">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-[#64678A]">Upcoming Events</span>
                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-[#E6E3FA] text-[#4B42E8]">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
                    </span>
                </div>
                <p class="mt-3 text-3xl font-bold tracking-tight text-[#111330]">{{ $totalUpcoming }}</p>
                <p class="mt-1 text-xs text-[#64678A]">Active on calendar</p>
            </div>

            <div class="rounded-3xl border border-[#E4E2F2] bg-white p-5 shadow-xs">
                <div class="flex items-center justify-between">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-[#64678A]">Confirmed Seats</span>
                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-[#E6E3FA] text-[#4B42E8]">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                    </span>
                </div>
                <p class="mt-3 text-3xl font-bold tracking-tight text-[#4B42E8]">
                    {{ $totalConfirmed }} <span class="text-base font-semibold text-[#9A9CB8]">/ {{ $totalCapacity }}</span>
                </p>
                <p class="mt-1 text-xs text-[#64678A]">Reserved capacity</p>
            </div>

            <div class="rounded-3xl border border-[#E4E2F2] bg-white p-5 shadow-xs">
                <div class="flex items-center justify-between">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-[#64678A]">Checked In</span>
                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-emerald-50 text-emerald-700">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M20 6 9 17l-5-5"/></svg>
                    </span>
                </div>
                <p class="mt-3 text-3xl font-bold tracking-tight text-emerald-700">{{ $totalCheckedIn }}</p>
                <p class="mt-1 text-xs text-[#64678A]">Arrived at the door</p>
            </div>

            <div class="rounded-3xl border border-[#E4E2F2] bg-white p-5 shadow-xs">
                <div class="flex items-center justify-between">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-[#64678A]">Waitlisted</span>
                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-amber-50 text-amber-600">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
                    </span>
                </div>
                <p class="mt-3 text-3xl font-bold tracking-tight text-amber-600">{{ $totalWaitlisted }}</p>
                <p class="mt-1 text-xs text-[#64678A]">Waiting for open seats</p>
            </div>
        </div>

        {{-- Upcoming Events Stats Sheet --}}
        <section data-tour="dashboard-table">
            <h2 class="text-xs font-bold uppercase tracking-wider text-[#64678A] mb-3 px-1">Upcoming Events Breakdown</h2>

            <div class="rounded-3xl border border-[#E4E2F2] bg-white shadow-xs overflow-hidden">
                @if ($upcomingEvents->isEmpty())
                    <div class="p-10 text-center text-sm text-[#64678A]">
                        No upcoming events yet.
                        @if (auth('staff')->user()->isOrganizer())
                            <a href="{{ route('staff.events.create') }}" class="font-bold text-[#4B42E8] hover:underline">Create one now</a>.
                        @endif
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-[#F0EEF9] text-sm">
                            <thead class="bg-[#FAF9FE] text-left text-[11px] font-bold uppercase tracking-wider text-[#64678A]">
                                <tr>
                                    <th class="px-5 py-3.5 min-w-[240px]">Event</th>
                                    <th class="px-3 py-3.5 text-center">Capacity</th>
                                    <th class="px-3 py-3.5 text-center">Confirmed</th>
                                    <th class="px-3 py-3.5 text-center">Waitlisted</th>
                                    <th class="px-3 py-3.5 text-center">Cancelled</th>
                                    <th class="px-3 py-3.5 text-center whitespace-nowrap">Checked In</th>
                                    <th class="px-3 py-3.5 text-center whitespace-nowrap">No-shows</th>
                                    <th class="px-5 py-3.5 text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#F0EEF9]">
                                @foreach ($upcomingEvents as $event)
                                    <tr class="hover:bg-[#FAF9FE] transition">
                                        <td class="px-5 py-4">
                                            <div class="font-bold text-[#111330]">{{ $event->title }}</div>
                                            <div class="mt-1 flex flex-wrap items-center gap-2 text-xs text-[#64678A]">
                                                <span class="inline-flex rounded-full px-2.5 py-0.5 text-[10px] font-bold {{ match($event->status) {
                                                    'published' => 'bg-emerald-50 text-emerald-800 border border-emerald-200/70',
                                                    'draft' => 'bg-slate-100 text-slate-700',
                                                    default => 'bg-rose-50 text-rose-800',
                                                } }}">
                                                    {{ ucfirst($event->status) }}
                                                </span>
                                                <span>{{ $event->formattedDate() }} · {{ $event->formattedTimeRange() }}</span>
                                            </div>
                                        </td>
                                        <td class="px-3 py-4 text-center font-semibold text-[#4B4E6D]">{{ $event->capacity }}</td>
                                        <td class="px-3 py-4 text-center font-bold text-[#4B42E8]">{{ $event->active_confirmed_count }}</td>
                                        <td class="px-3 py-4 text-center font-semibold text-amber-600">{{ $event->waitlisted_count }}</td>
                                        <td class="px-3 py-4 text-center text-[#64678A]">{{ $event->cancelled_count }}</td>
                                        <td class="px-3 py-4 text-center font-bold text-emerald-700">{{ $event->checked_in_count }}</td>
                                        <td class="px-3 py-4 text-center font-semibold text-rose-700">
                                            @if ($event->no_shows_count === null)
                                                <span class="text-[#9A9CB8] font-normal" title="Shown only after the event starts">—</span>
                                            @else
                                                {{ $event->no_shows_count }}
                                            @endif
                                        </td>
                                        <td class="px-5 py-4 text-right whitespace-nowrap">
                                            <div class="inline-flex items-center gap-1.5">
                                                <a href="{{ route('staff.attendees.index', $event) }}"
                                                   class="btn-lift inline-flex items-center gap-1.5 rounded-full border border-[#E4E2F2] bg-white px-3.5 py-1.5 text-xs font-bold text-[#111330] hover:bg-[#F3F2FA]">
                                                    <svg class="h-3.5 w-3.5 text-[#64678A]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                                                    <span>Attendees</span>
                                                </a>
                                                @if (auth('staff')->user()->isOrganizer())
                                                    <a href="{{ route('staff.attendees.export', $event) }}"
                                                       class="btn-lift inline-flex items-center gap-1 rounded-full bg-[#E6E3FA] px-3.5 py-1.5 text-xs font-bold text-[#080C54] hover:bg-[#D7D3F5]">
                                                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                                                        <span>CSV</span>
                                                    </a>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
            <p class="mt-2.5 px-1 text-xs text-[#64678A]">
                * <strong>Confirmed</strong> counts all confirmed seats (including checked-in attendees). <strong>No-shows</strong> appear only after an event starts.
            </p>
        </section>

        @if ($pastEvents->isNotEmpty())
            <section>
                <h2 class="text-xs font-bold uppercase tracking-wider text-[#64678A] mb-3 px-1">Past Events</h2>
                <div class="rounded-3xl border border-[#E4E2F2] bg-white shadow-xs overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-[#F0EEF9] text-sm">
                            <thead class="bg-[#FAF9FE] text-left text-[11px] font-bold uppercase tracking-wider text-[#64678A]">
                                <tr>
                                    <th class="px-5 py-3">Event</th>
                                    <th class="px-3 py-3 text-center">Capacity</th>
                                    <th class="px-3 py-3 text-center">Confirmed</th>
                                    <th class="px-3 py-3 text-center">Checked In</th>
                                    <th class="px-3 py-3 text-center">No-shows</th>
                                    @if (auth('staff')->user()->isOrganizer())
                                        <th class="px-5 py-3 text-right">Export</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#F0EEF9]">
                                @foreach ($pastEvents as $event)
                                    <tr class="hover:bg-[#FAF9FE] transition">
                                        <td class="px-5 py-3.5">
                                            <div class="font-bold text-[#111330]">{{ $event->title }}</div>
                                            <div class="text-xs text-[#64678A]">{{ $event->formattedDate() }}</div>
                                        </td>
                                        <td class="px-3 py-3.5 text-center text-[#64678A]">{{ $event->capacity }}</td>
                                        <td class="px-3 py-3.5 text-center text-[#111330]">{{ $event->active_confirmed_count }}</td>
                                        <td class="px-3 py-3.5 text-center font-bold text-emerald-700">{{ $event->checked_in_count }}</td>
                                        <td class="px-3 py-3.5 text-center text-rose-700">{{ $event->no_shows_count ?? 0 }}</td>
                                        @if (auth('staff')->user()->isOrganizer())
                                            <td class="px-5 py-3.5 text-right">
                                                <a href="{{ route('staff.attendees.export', $event) }}"
                                                   class="btn-lift inline-flex items-center gap-1.5 rounded-full border border-[#E4E2F2] bg-white px-3.5 py-1.5 text-xs font-bold text-[#111330] hover:bg-[#F3F2FA]">
                                                    <svg class="h-3.5 w-3.5 text-[#64678A]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                                                    <span>Export CSV</span>
                                                </a>
                                            </td>
                                        @endif
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>
        @endif
    </div>
@endsection
