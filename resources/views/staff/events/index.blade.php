@extends('layouts.app')

@section('title', 'Manage Events · Staff')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-slate-900">Manage Events</h1>
                <p class="mt-1 text-sm text-slate-600">
                    Create, edit, publish, or close events. Only <strong>Published</strong> events appear to attendees.
                </p>
            </div>
            <a href="{{ route('staff.events.create') }}"
               class="inline-flex items-center justify-center rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-bold text-white hover:bg-indigo-700 transition">
                + Create Event
            </a>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white shadow-xs overflow-hidden">
            @if ($events->isEmpty())
                <div class="p-8 text-center text-sm text-slate-500">No events created yet.</div>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-sm">
                        <thead class="bg-slate-50 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                            <tr>
                                <th class="px-4 py-3">Event</th>
                                <th class="px-4 py-3">Schedule (Cebu)</th>
                                <th class="px-4 py-3">Capacity</th>
                                <th class="px-4 py-3">Status</th>
                                <th class="px-4 py-3 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($events as $event)
                                <tr class="hover:bg-slate-50/70">
                                    <td class="px-4 py-3.5">
                                        <div class="font-bold text-slate-900">{{ $event->title }}</div>
                                        <div class="text-xs text-slate-500">{{ $event->venue }}</div>
                                    </td>
                                    <td class="px-4 py-3.5 text-xs text-slate-700 whitespace-nowrap">
                                        <div class="font-semibold">{{ $event->formattedDate() }}</div>
                                        <div class="text-slate-500">{{ $event->formattedTimeRange() }}</div>
                                    </td>
                                    <td class="px-4 py-3.5 whitespace-nowrap">
                                        <span class="font-bold text-slate-900">{{ $event->active_count }} / {{ $event->capacity }}</span>
                                        @if ($event->waitlisted_count > 0)
                                            <div class="text-xs text-amber-700 font-medium">+{{ $event->waitlisted_count }} waitlisted</div>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3.5 whitespace-nowrap">
                                        <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-bold {{ match($event->status) {
                                            'published' => 'bg-emerald-100 text-emerald-800',
                                            'draft' => 'bg-slate-200 text-slate-700',
                                            default => 'bg-rose-100 text-rose-800',
                                        } }}">
                                            {{ ucfirst($event->status) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3.5 text-right whitespace-nowrap">
                                        <div class="inline-flex flex-wrap items-center justify-end gap-1.5">
                                            <a href="{{ route('staff.events.edit', $event) }}"
                                               class="rounded-lg border border-slate-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                                                Edit
                                            </a>

                                            @if ($event->status === 'draft')
                                                <form method="POST" action="{{ route('staff.events.status', $event) }}" class="inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="status" value="published">
                                                    <button type="submit"
                                                            class="rounded-lg bg-emerald-600 px-2.5 py-1.5 text-xs font-bold text-white hover:bg-emerald-700 cursor-pointer">
                                                        Publish
                                                    </button>
                                                </form>
                                            @elseif ($event->status === 'published')
                                                <form method="POST" action="{{ route('staff.events.status', $event) }}" class="inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="status" value="closed">
                                                    <button type="submit"
                                                            class="rounded-lg border border-rose-300 bg-rose-50 px-2.5 py-1.5 text-xs font-semibold text-rose-700 hover:bg-rose-100 cursor-pointer">
                                                        Close
                                                    </button>
                                                </form>
                                            @else
                                                <form method="POST" action="{{ route('staff.events.status', $event) }}" class="inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="status" value="published">
                                                    <button type="submit"
                                                            class="rounded-lg border border-emerald-300 bg-emerald-50 px-2.5 py-1.5 text-xs font-semibold text-emerald-800 hover:bg-emerald-100 cursor-pointer">
                                                        Reopen
                                                    </button>
                                                </form>
                                            @endif

                                            <a href="{{ route('staff.attendees.index', $event) }}"
                                               class="rounded-lg border border-indigo-200 bg-indigo-50 px-2.5 py-1.5 text-xs font-semibold text-indigo-700 hover:bg-indigo-100">
                                                Attendees
                                            </a>
                                        </div>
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
