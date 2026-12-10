@extends('layouts.staff')

@section('title', 'Manage Events · Cebu Events Staff')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-[#111330]">Manage Events</h1>
                <p class="mt-1 text-sm text-[#64678A]">
                    Create, edit, publish, or close events. Only <strong>Published</strong> events appear to attendees.
                </p>
            </div>
            <a href="{{ route('staff.events.create') }}"
               data-tour="create-event-btn"
               class="btn-lift inline-flex items-center justify-center gap-2 rounded-full bg-[#4B42E8] px-5 py-2.5 text-sm font-bold text-white hover:bg-[#3D34D6] shadow-xs">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M12 5v14M5 12h14"/></svg>
                <span>Create Event</span>
            </a>
        </div>

        <div class="rounded-3xl border border-[#E4E2F2] bg-white shadow-sm overflow-hidden">
            @if ($events->isEmpty())
                <div class="p-10 text-center text-sm text-[#64678A]">No events created yet.</div>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-[#F0EEF9] text-sm">
                        <thead class="bg-[#FAF9FE] text-left text-[11px] font-bold uppercase tracking-wider text-[#64678A]">
                            <tr>
                                <th class="px-5 py-3.5">Event</th>
                                <th class="px-4 py-3.5">Schedule (Cebu)</th>
                                <th class="px-4 py-3.5">Capacity</th>
                                <th class="px-4 py-3.5">Status</th>
                                <th class="px-5 py-3.5 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#F0EEF9]">
                            @foreach ($events as $event)
                                <tr class="hover:bg-[#FAF9FE] transition">
                                    <td class="px-5 py-4">
                                        <div class="font-bold text-[#111330]">{{ $event->title }}</div>
                                        <div class="text-xs text-[#64678A]">{{ $event->venue }}</div>
                                    </td>
                                    <td class="px-4 py-4 text-xs text-[#4B4E6D] whitespace-nowrap">
                                        <div class="font-bold text-[#111330]">{{ $event->formattedDate() }}</div>
                                        <div class="text-[#64678A]">{{ $event->formattedTimeRange() }}</div>
                                    </td>
                                    <td class="px-4 py-4 whitespace-nowrap">
                                        <span class="font-extrabold text-[#111330]">{{ $event->active_count }} / {{ $event->capacity }}</span>
                                        @if ($event->waitlisted_count > 0)
                                            <div class="text-xs text-amber-700 font-semibold">+{{ $event->waitlisted_count }} waitlisted</div>
                                        @endif
                                    </td>
                                    <td class="px-4 py-4 whitespace-nowrap">
                                        @php
                                            $ended = $event->hasEnded();
                                            $full = $event->active_count >= $event->capacity;
                                        @endphp
                                        <div class="flex flex-wrap items-center gap-1.5">
                                            <span class="inline-flex items-center rounded-full px-3 py-0.5 text-xs font-bold {{ match($event->status) {
                                                'published' => 'bg-emerald-50 text-emerald-800 border border-emerald-200/70',
                                                'draft' => 'bg-slate-100 text-slate-700',
                                                default => 'bg-rose-50 text-rose-800 border border-rose-200/70',
                                            } }}">
                                                {{ ucfirst($event->status) }}
                                            </span>
                                            @if ($event->status === 'published')
                                                @if ($ended)
                                                    <span class="inline-flex items-center rounded-full bg-slate-100 px-2.5 py-0.5 text-[11px] font-bold text-slate-600">
                                                        Ended
                                                    </span>
                                                @elseif ($full)
                                                    <span class="inline-flex items-center rounded-full bg-amber-50 border border-amber-200/80 px-2.5 py-0.5 text-[11px] font-bold text-amber-800">
                                                        Full · Waitlist
                                                    </span>
                                                @else
                                                    <span class="inline-flex items-center gap-1 rounded-full bg-[#F0EEFF] px-2.5 py-0.5 text-[11px] font-bold text-[#4B42E8]">
                                                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                                        Open
                                                    </span>
                                                @endif
                                            @elseif ($event->status === 'draft')
                                                <span class="text-[11px] font-medium text-[#8C8FAE]">Hidden</span>
                                            @else
                                                <span class="text-[11px] font-medium text-rose-600">Reg. stopped</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-5 py-4 text-right whitespace-nowrap">
                                        <div class="inline-flex flex-wrap items-center justify-end gap-1.5">
                                            <a href="{{ route('staff.events.edit', $event) }}"
                                               class="rounded-full border border-[#E4E2F2] bg-white px-3.5 py-1.5 text-xs font-bold text-[#111330] hover:bg-[#F3F2FA]">
                                                Edit
                                            </a>

                                            @if ($event->status === 'draft')
                                                <form method="POST" action="{{ route('staff.events.status', $event) }}" class="inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="status" value="published">
                                                    <button type="submit"
                                                            class="rounded-full bg-emerald-600 px-3.5 py-1.5 text-xs font-bold text-white hover:bg-emerald-700 cursor-pointer">
                                                        Publish
                                                    </button>
                                                </form>
                                            @elseif ($event->status === 'published')
                                                <form method="POST" action="{{ route('staff.events.status', $event) }}" class="inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="status" value="closed">
                                                    <button type="submit"
                                                            class="rounded-full border border-rose-200 bg-rose-50 px-3.5 py-1.5 text-xs font-bold text-rose-700 hover:bg-rose-100 cursor-pointer">
                                                        Close
                                                    </button>
                                                </form>
                                            @else
                                                <form method="POST" action="{{ route('staff.events.status', $event) }}" class="inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <input type="hidden" name="status" value="published">
                                                    <button type="submit"
                                                            class="rounded-full border border-emerald-200 bg-emerald-50 px-3.5 py-1.5 text-xs font-bold text-emerald-800 hover:bg-emerald-100 cursor-pointer">
                                                        Reopen
                                                    </button>
                                                </form>
                                            @endif

                                            <a href="{{ route('staff.attendees.index', $event) }}"
                                               class="rounded-full bg-[#E6E3FA] px-3.5 py-1.5 text-xs font-bold text-[#080C54] hover:bg-[#D7D3F5]">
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
