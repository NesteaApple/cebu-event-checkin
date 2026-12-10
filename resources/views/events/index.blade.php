@extends('layouts.app')

@section('title', 'Upcoming Events · Cebu Event Check-in')

@section('content')
    <div class="mb-6 sm:mb-8">
        <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-slate-900">
            Upcoming Events in Cebu
        </h1>
        <p class="mt-1.5 text-sm sm:text-base text-slate-600">
            Pick a free event, register in seconds, and get your mobile QR ticket for fast door check-in.
        </p>
    </div>

    @if ($upcomingEvents->isEmpty())
        <div class="rounded-2xl border border-slate-200 bg-white p-8 text-center">
            <p class="text-slate-600 font-medium">No upcoming events right now. Please check back soon!</p>
        </div>
    @else
        <div class="grid gap-5 sm:grid-cols-2">
            @foreach ($upcomingEvents as $event)
                @php
                    $spotsLeft = max(0, $event->capacity - $event->active_count);
                    $isFull = $spotsLeft === 0;
                @endphp

                <article class="rounded-2xl border border-slate-200 bg-white p-5 sm:p-6 shadow-xs hover:shadow-md transition flex flex-col justify-between">
                    <div>
                        <div class="flex items-start justify-between gap-3">
                            <span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold {{ $isFull ? 'bg-rose-100 text-rose-800' : 'bg-emerald-100 text-emerald-800' }}">
                                @if ($isFull)
                                    Full
                                @else
                                    {{ $spotsLeft }} of {{ $event->capacity }} spots left
                                @endif
                            </span>

                            @if ($event->isEventDay())
                                <span class="inline-flex items-center rounded-full bg-indigo-100 px-2.5 py-1 text-xs font-semibold text-indigo-800">
                                    Today
                                </span>
                            @endif
                        </div>

                        <h2 class="mt-3 text-xl font-bold text-slate-900">
                            <a href="{{ route('events.show', $event) }}" class="hover:text-indigo-600 transition">
                                {{ $event->title }}
                            </a>
                        </h2>

                        <dl class="mt-3 space-y-1.5 text-sm text-slate-600">
                            <div class="flex items-center gap-2">
                                <span class="font-semibold text-slate-800">Date:</span>
                                <span>{{ $event->formattedDate() }}</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="font-semibold text-slate-800">Time:</span>
                                <span>{{ $event->formattedTimeRange() }}</span>
                            </div>
                            <div class="flex items-start gap-2">
                                <span class="font-semibold text-slate-800">Venue:</span>
                                <span>{{ $event->venue }}</span>
                            </div>
                        </dl>
                    </div>

                    <div class="mt-5 pt-4 border-t border-slate-100 flex items-center justify-between gap-3">
                        <span class="text-xs font-medium text-slate-500">Free Admission</span>
                        <a href="{{ route('events.show', $event) }}"
                           class="inline-flex items-center justify-center rounded-xl px-4 py-2.5 text-sm font-semibold transition {{ $isFull ? 'bg-slate-100 text-slate-700 hover:bg-slate-200' : 'bg-indigo-600 text-white hover:bg-indigo-700' }}">
                            {{ $isFull ? 'View Details (Full)' : 'View & Register →' }}
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    @endif

    @if ($pastEvents->isNotEmpty())
        <section class="mt-10">
            <h2 class="text-lg font-bold text-slate-700 mb-3">Past Events</h2>
            <div class="grid gap-4 sm:grid-cols-2">
                @foreach ($pastEvents as $event)
                    <article class="rounded-2xl border border-slate-200 bg-slate-100/80 p-5 opacity-85">
                        <div class="flex items-center justify-between gap-2">
                            <span class="inline-flex items-center rounded-full bg-slate-300 text-slate-800 px-2.5 py-0.5 text-xs font-semibold">
                                Ended
                            </span>
                            <span class="text-xs text-slate-500">{{ $event->formattedDate() }}</span>
                        </div>
                        <h3 class="mt-2 font-bold text-slate-800">{{ $event->title }}</h3>
                        <p class="mt-1 text-xs text-slate-600">
                            {{ $event->formattedTimeRange() }} · {{ $event->venue }}
                        </p>
                    </article>
                @endforeach
            </div>
        </section>
    @endif
@endsection
