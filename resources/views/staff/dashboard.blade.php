@extends('layouts.staff')

@section('title', 'Dashboard · Cebu Events Staff')

@section('content')
    <div class="space-y-8">
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-[#111330]">Staff Dashboard</h1>
                <p class="mt-1 text-sm text-[#64678A]">
                    Live capacities, registrations, waitlists, check-ins, and no-shows across Cebu events.
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-2.5">
                @if (auth('staff')->user()->isOrganizer())
                    <a href="{{ route('staff.events.create') }}"
                       class="rounded-full bg-[#4B42E8] px-5 py-2.5 text-sm font-bold text-white hover:bg-[#3D34D6] shadow-xs transition">
                        + New Event
                    </a>
                @endif
                <a href="{{ route('staff.checkin.index') }}"
                   class="rounded-full bg-[#080C54] px-5 py-2.5 text-sm font-bold text-white hover:bg-[#121870] transition">
                    Open Door Check-in
                </a>
            </div>
        </div>

        {{-- Upcoming Events Stats Sheet --}}
        <section data-tour="dashboard-table">
            <h2 class="text-xs font-bold uppercase tracking-wider text-[#64678A] mb-3 px-1">Upcoming Events</h2>

            <div class="rounded-3xl border border-[#E4E2F2] bg-white shadow-sm overflow-hidden">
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
                                    <th class="px-5 py-3.5">Event</th>
                                    <th class="px-3 py-3.5 text-center">Capacity</th>
                                    <th class="px-3 py-3.5 text-center">Confirmed</th>
                                    <th class="px-3 py-3.5 text-center">Waitlisted</th>
                                    <th class="px-3 py-3.5 text-center">Cancelled</th>
                                    <th class="px-3 py-3.5 text-center">Checked In</th>
                                    <th class="px-3 py-3.5 text-center">No-shows</th>
                                    <th class="px-5 py-3.5 text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#F0EEF9]">
                                @foreach ($upcomingEvents as $event)
                                    <tr class="hover:bg-[#FAF9FE] transition">
                                        <td class="px-5 py-4">
                                            <div class="flex items-center gap-2">
                                                <span class="font-bold text-[#111330]">{{ $event->title }}</span>
                                                <span class="rounded-full px-2.5 py-0.5 text-[11px] font-bold {{ match($event->status) {
                                                    'published' => 'bg-emerald-50 text-emerald-800 border border-emerald-200/70',
                                                    'draft' => 'bg-slate-100 text-slate-700',
                                                    default => 'bg-rose-50 text-rose-800',
                                                } }}">
                                                    {{ ucfirst($event->status) }}
                                                </span>
                                            </div>
                                            <div class="mt-0.5 text-xs text-[#64678A]">
                                                {{ $event->formattedDate() }} · {{ $event->formattedTimeRange() }}
                                            </div>
                                        </td>
                                        <td class="px-3 py-4 text-center font-semibold text-[#4B4E6D]">{{ $event->capacity }}</td>
                                        <td class="px-3 py-4 text-center font-extrabold text-[#4B42E8]">{{ $event->active_confirmed_count }}</td>
                                        <td class="px-3 py-4 text-center font-bold text-amber-700">{{ $event->waitlisted_count }}</td>
                                        <td class="px-3 py-4 text-center text-[#64678A]">{{ $event->cancelled_count }}</td>
                                        <td class="px-3 py-4 text-center font-extrabold text-emerald-700">{{ $event->checked_in_count }}</td>
                                        <td class="px-3 py-4 text-center font-bold text-rose-700">
                                            @if ($event->no_shows_count === null)
                                                <span class="text-[#9A9CB8] font-normal" title="Shown only after the event starts">—</span>
                                            @else
                                                {{ $event->no_shows_count }}
                                            @endif
                                        </td>
                                        <td class="px-5 py-4 text-right whitespace-nowrap space-x-1.5">
                                            <a href="{{ route('staff.attendees.index', $event) }}"
                                               class="inline-flex rounded-full border border-[#E4E2F2] bg-white px-3.5 py-1.5 text-xs font-bold text-[#111330] hover:bg-[#F3F2FA]">
                                                Attendees
                                            </a>
                                            @if (auth('staff')->user()->isOrganizer())
                                                <a href="{{ route('staff.attendees.export', $event) }}"
                                                   class="inline-flex rounded-full bg-[#E6E3FA] px-3.5 py-1.5 text-xs font-bold text-[#080C54] hover:bg-[#D7D3F5]">
                                                    CSV
                                                </a>
                                            @endif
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
                <div class="rounded-3xl border border-[#E4E2F2] bg-white shadow-sm overflow-hidden">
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
                                    <tr>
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
                                                   class="inline-flex rounded-full border border-[#E4E2F2] bg-white px-3.5 py-1 text-xs font-bold text-[#111330] hover:bg-[#F3F2FA]">
                                                    Export CSV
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
