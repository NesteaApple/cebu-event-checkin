@extends('layouts.app')

@section('title', 'Staff Dashboard · Cebu Event Check-in')

@section('content')
    <div class="space-y-8">
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-slate-900">Staff Dashboard</h1>
                <p class="mt-1 text-sm text-slate-600">
                    Live overview of capacities, registrations, waitlists, check-ins, and no-shows across events.
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                @if (auth('staff')->user()->isOrganizer())
                    <a href="{{ route('staff.events.create') }}"
                       class="rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-bold text-white hover:bg-indigo-700 transition">
                        + New Event
                    </a>
                @endif
                <a href="{{ route('staff.checkin.index') }}"
                   class="rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-bold text-slate-700 hover:bg-slate-50 transition">
                    Open Door Check-in
                </a>
            </div>
        </div>

        {{-- Upcoming Events Stats Table --}}
        <section>
            <h2 class="text-sm font-bold uppercase tracking-wider text-slate-500 mb-3">Upcoming Events</h2>

            <div class="rounded-2xl border border-slate-200 bg-white shadow-xs overflow-hidden">
                @if ($upcomingEvents->isEmpty())
                    <div class="p-8 text-center text-sm text-slate-500">
                        No upcoming events yet. <a href="{{ route('staff.events.create') }}" class="font-semibold text-indigo-600 hover:underline">Create one now</a>.
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-200 text-sm">
                            <thead class="bg-slate-50 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                                <tr>
                                    <th class="px-4 py-3">Event</th>
                                    <th class="px-3 py-3 text-center">Capacity</th>
                                    <th class="px-3 py-3 text-center">Confirmed</th>
                                    <th class="px-3 py-3 text-center">Waitlisted</th>
                                    <th class="px-3 py-3 text-center">Cancelled</th>
                                    <th class="px-3 py-3 text-center">Checked In</th>
                                    <th class="px-3 py-3 text-center">No-shows</th>
                                    <th class="px-4 py-3 text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach ($upcomingEvents as $event)
                                    <tr class="hover:bg-slate-50/70">
                                        <td class="px-4 py-3.5">
                                            <div class="flex items-center gap-2">
                                                <span class="font-bold text-slate-900">{{ $event->title }}</span>
                                                <span class="rounded-full px-2 py-0.5 text-[11px] font-bold {{ match($event->status) {
                                                    'published' => 'bg-emerald-100 text-emerald-800',
                                                    'draft' => 'bg-slate-200 text-slate-700',
                                                    default => 'bg-rose-100 text-rose-800',
                                                } }}">
                                                    {{ ucfirst($event->status) }}
                                                </span>
                                            </div>
                                            <div class="mt-0.5 text-xs text-slate-500">
                                                {{ $event->formattedDate() }} · {{ $event->formattedTimeRange() }}
                                            </div>
                                        </td>
                                        <td class="px-3 py-3.5 text-center font-semibold text-slate-700">{{ $event->capacity }}</td>
                                        <td class="px-3 py-3.5 text-center font-bold text-indigo-700">{{ $event->active_confirmed_count }}</td>
                                        <td class="px-3 py-3.5 text-center font-semibold text-amber-700">{{ $event->waitlisted_count }}</td>
                                        <td class="px-3 py-3.5 text-center text-slate-500">{{ $event->cancelled_count }}</td>
                                        <td class="px-3 py-3.5 text-center font-bold text-emerald-700">{{ $event->checked_in_count }}</td>
                                        <td class="px-3 py-3.5 text-center font-semibold text-rose-700">
                                            @if ($event->no_shows_count === null)
                                                <span class="text-slate-400 font-normal" title="Shown only after the event starts">—</span>
                                            @else
                                                {{ $event->no_shows_count }}
                                            @endif
                                        </td>
                                        <td class="px-4 py-3.5 text-right whitespace-nowrap space-x-1.5">
                                            <a href="{{ route('staff.attendees.index', $event) }}"
                                               class="inline-flex rounded-lg border border-slate-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                                Attendees
                                            </a>
                                            @if (auth('staff')->user()->isOrganizer())
                                                <a href="{{ route('staff.attendees.export', $event) }}"
                                                   class="inline-flex rounded-lg border border-emerald-300 bg-emerald-50 px-2.5 py-1.5 text-xs font-semibold text-emerald-800 hover:bg-emerald-100">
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
            <p class="mt-2 text-xs text-slate-500">
                * <strong>Confirmed</strong> counts all confirmed seats (including checked-in attendees). <strong>No-shows</strong> (confirmed but not checked in) appear only after an event starts.
            </p>
        </section>

        {{-- Past Events Summary --}}
        @if ($pastEvents->isNotEmpty())
            <section>
                <h2 class="text-sm font-bold uppercase tracking-wider text-slate-500 mb-3">Past Events</h2>
                <div class="rounded-2xl border border-slate-200 bg-white shadow-xs overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-200 text-sm">
                            <thead class="bg-slate-50 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                                <tr>
                                    <th class="px-4 py-3">Event</th>
                                    <th class="px-3 py-3 text-center">Capacity</th>
                                    <th class="px-3 py-3 text-center">Confirmed</th>
                                    <th class="px-3 py-3 text-center">Checked In</th>
                                    <th class="px-3 py-3 text-center">No-shows</th>
                                    <th class="px-4 py-3 text-right">Export</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach ($pastEvents as $event)
                                    <tr>
                                        <td class="px-4 py-3">
                                            <div class="font-semibold text-slate-800">{{ $event->title }}</div>
                                            <div class="text-xs text-slate-500">{{ $event->formattedDate() }}</div>
                                        </td>
                                        <td class="px-3 py-3 text-center text-slate-600">{{ $event->capacity }}</td>
                                        <td class="px-3 py-3 text-center text-slate-700">{{ $event->active_confirmed_count }}</td>
                                        <td class="px-3 py-3 text-center font-semibold text-emerald-700">{{ $event->checked_in_count }}</td>
                                        <td class="px-3 py-3 text-center text-rose-700">{{ $event->no_shows_count ?? 0 }}</td>
                                        <td class="px-4 py-3 text-right">
                                            <a href="{{ route('staff.attendees.export', $event) }}"
                                               class="inline-flex rounded-lg border border-slate-300 bg-white px-2.5 py-1 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                                Export CSV
                                            </a>
                                        </td>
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
