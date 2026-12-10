@extends('layouts.app')

@section('title', 'Attendees · ' . $event->title)

@section('content')
    <div class="space-y-6">
        {{-- Header & Event Switcher --}}
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-extrabold tracking-tight text-slate-900">Attendee List</h1>
                <p class="mt-1 text-sm text-slate-600">
                    {{ $event->title }} · {{ $event->formattedDate() }} ({{ $event->formattedTimeRange() }})
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <select aria-label="Switch event"
                        onchange="window.location.href = this.value"
                        class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm font-semibold text-slate-800 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    @foreach ($events as $ev)
                        <option value="{{ route('staff.attendees.index', $ev) }}" @selected($ev->id === $event->id)>
                            {{ $ev->title }}
                        </option>
                    @endforeach
                </select>
                <a href="{{ route('staff.checkin.index', ['event_id' => $event->id]) }}"
                   class="rounded-xl bg-indigo-600 px-4 py-2 text-sm font-bold text-white hover:bg-indigo-700 transition">
                    Open Check-in
                </a>
            </div>
        </div>

        {{-- Top Totals --}}
        <div class="grid gap-4 sm:grid-cols-3">
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs">
                <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Registered / Capacity</p>
                <p class="mt-2 text-3xl font-extrabold text-slate-900">
                    {{ $registeredTotal }} <span class="text-lg font-semibold text-slate-400">/ {{ $event->capacity }}</span>
                </p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs">
                <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Checked In / Registered</p>
                <p class="mt-2 text-3xl font-extrabold text-emerald-700">
                    {{ $checkedInTotal }} <span class="text-lg font-semibold text-slate-400">/ {{ $registeredTotal }}</span>
                </p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs">
                <p class="text-xs font-bold uppercase tracking-wider text-slate-500">Spots Left</p>
                <p class="mt-2 text-3xl font-extrabold {{ $spotsLeft === 0 ? 'text-rose-600' : 'text-indigo-700' }}">
                    {{ $spotsLeft }}
                </p>
            </div>
        </div>

        {{-- Search Bar --}}
        <form method="GET" action="{{ route('staff.attendees.index', $event) }}" class="flex flex-col sm:flex-row gap-2.5">
            <input type="search" name="q" value="{{ $search }}"
                   placeholder="Search by attendee name or ticket code..."
                   class="flex-1 rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm shadow-xs focus:outline-none focus:ring-2 focus:ring-indigo-500">
            <button type="submit"
                    class="rounded-xl bg-slate-900 px-5 py-2.5 text-sm font-bold text-white hover:bg-slate-800 transition cursor-pointer">
                Search
            </button>
            @if ($search !== '')
                <a href="{{ route('staff.attendees.index', $event) }}"
                   class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                    Clear
                </a>
            @endif
        </form>

        {{-- Attendee Table --}}
        <div class="rounded-2xl border border-slate-200 bg-white shadow-xs overflow-hidden">
            @if ($registrations->isEmpty())
                <div class="p-8 text-center text-sm text-slate-500">
                    @if ($search !== '')
                        No attendees matched "<strong>{{ $search }}</strong>".
                    @else
                        No registrations for this event yet.
                    @endif
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-sm">
                        <thead class="bg-slate-50 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                            <tr>
                                <th class="px-4 py-3">Name</th>
                                <th class="px-4 py-3">Email &amp; Mobile</th>
                                <th class="px-4 py-3">Ticket Code</th>
                                <th class="px-4 py-3">Registered At</th>
                                <th class="px-4 py-3">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($registrations as $reg)
                                <tr class="hover:bg-slate-50/70">
                                    <td class="px-4 py-3.5 font-semibold text-slate-900 whitespace-nowrap">
                                        {{ $reg->full_name }}
                                    </td>
                                    <td class="px-4 py-3.5 text-slate-600">
                                        <div>{{ $reg->email }}</div>
                                        <div class="text-xs text-slate-500">{{ $reg->mobile }}</div>
                                    </td>
                                    <td class="px-4 py-3.5 font-mono text-xs font-bold text-slate-800 whitespace-nowrap">
                                        {{ $reg->ticket_code }}
                                    </td>
                                    <td class="px-4 py-3.5 text-xs text-slate-600 whitespace-nowrap">
                                        {{ $reg->formattedRegisteredTime() }}
                                    </td>
                                    <td class="px-4 py-3.5 whitespace-nowrap">
                                        @if ($reg->isCheckedIn())
                                            <span class="inline-flex items-center rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-bold text-emerald-800">
                                                ✓ Checked in
                                            </span>
                                            <div class="mt-0.5 text-[11px] text-slate-500">
                                                {{ $reg->formattedCheckedInTime() }}
                                            </div>
                                        @elseif ($reg->isConfirmed())
                                            <span class="inline-flex items-center rounded-full bg-indigo-100 px-2.5 py-0.5 text-xs font-bold text-indigo-800">
                                                Confirmed
                                            </span>
                                        @elseif ($reg->isWaitlisted())
                                            <span class="inline-flex items-center rounded-full bg-amber-100 px-2.5 py-0.5 text-xs font-bold text-amber-900">
                                                Waitlisted
                                            </span>
                                        @else
                                            <span class="inline-flex items-center rounded-full bg-rose-100 px-2.5 py-0.5 text-xs font-bold text-rose-800">
                                                Cancelled
                                            </span>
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
