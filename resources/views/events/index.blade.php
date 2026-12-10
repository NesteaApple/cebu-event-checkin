@extends('layouts.app')

@section('title', 'Upcoming Events · Cebu Event Check-in')

@section('content')
    {{-- Clean, Uncluttered Hero Header --}}
    <section class="mb-8 rounded-3xl border border-indigo-100 bg-gradient-to-br from-white via-white to-indigo-50/70 p-6 sm:p-8 shadow-xs">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-5">
            <div class="max-w-xl">
                <span class="inline-flex items-center gap-1.5 rounded-full bg-indigo-50 border border-indigo-100 px-3 py-1 text-xs font-bold text-indigo-700">
                    Cebu Tech Community · Free Admission
                </span>
                <h1 class="mt-3 text-2xl sm:text-4xl font-extrabold tracking-tight text-slate-900">
                    Upcoming Events in Cebu
                </h1>
                <p class="mt-2 text-sm sm:text-base text-slate-600 leading-relaxed">
                    Reserve your free seat in seconds and receive an instant mobile QR ticket for smooth door check-in.
                </p>
            </div>
            <div class="flex flex-wrap gap-2.5 shrink-0">
                <a href="{{ route('tickets.lookup.form') }}"
                   class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-bold text-slate-800 hover:bg-slate-50 shadow-2xs transition">
                    Find My Ticket
                </a>
            </div>
        </div>
    </section>

    @if ($upcomingEvents->isEmpty())
        <div class="rounded-2xl border border-slate-200 bg-white p-10 text-center">
            <p class="text-slate-600 font-medium">No upcoming events right now. Please check back soon!</p>
        </div>
    @else
        <div class="grid gap-5 sm:grid-cols-2">
            @foreach ($upcomingEvents as $event)
                @php
                    $spotsLeft = max(0, $event->capacity - $event->active_count);
                    $isFull = $spotsLeft === 0;
                    $percentFilled = $event->capacity > 0 ? min(100, (int) round(($event->active_count / $event->capacity) * 100)) : 100;
                    $barColor = $isFull ? 'bg-rose-500' : ($percentFilled >= 80 ? 'bg-amber-500' : 'bg-emerald-500');
                @endphp

                <article class="group rounded-2xl border border-slate-200 bg-white p-5 sm:p-6 shadow-xs hover:shadow-md hover:border-indigo-200 transition flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between gap-2">
                            <span class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-bold {{ $isFull ? 'bg-rose-100 text-rose-800' : 'bg-emerald-100 text-emerald-800' }}">
                                @if ($isFull)
                                    Full
                                @else
                                    {{ $spotsLeft }} of {{ $event->capacity }} spots left
                                @endif
                            </span>

                            @if ($event->isEventDay())
                                <span class="inline-flex items-center gap-1 rounded-full bg-indigo-100 px-2.5 py-1 text-xs font-bold text-indigo-800">
                                    <span class="h-1.5 w-1.5 rounded-full bg-indigo-600"></span>
                                    Happening Today
                                </span>
                            @endif
                        </div>

                        <h2 class="mt-3.5 text-xl font-extrabold text-slate-900 group-hover:text-indigo-600 transition">
                            <a href="{{ route('events.show', $event) }}">
                                {{ $event->title }}
                            </a>
                        </h2>

                        {{-- Crisp Schedule & Venue Info --}}
                        <dl class="mt-3.5 space-y-2 text-sm text-slate-600">
                            <div class="flex items-center gap-2.5">
                                <svg class="h-4 w-4 text-slate-400 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
                                <span class="font-medium text-slate-800">{{ $event->formattedDate() }}</span>
                            </div>
                            <div class="flex items-center gap-2.5">
                                <svg class="h-4 w-4 text-slate-400 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
                                <span>{{ $event->formattedTimeRange() }}</span>
                            </div>
                            <div class="flex items-start gap-2.5">
                                <svg class="h-4 w-4 text-slate-400 shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                                <span>{{ $event->venue }}</span>
                            </div>
                        </dl>

                        {{-- Seat Progress Bar --}}
                        <div class="mt-4">
                            <div class="h-1.5 w-full rounded-full bg-slate-100 overflow-hidden">
                                <div class="h-full rounded-full {{ $barColor }}" style="width: {{ $percentFilled }}%"></div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-5 pt-4 border-t border-slate-100 flex items-center justify-between gap-3">
                        <span class="text-xs font-semibold text-slate-500">Free Ticket</span>
                        <a href="{{ route('events.show', $event) }}"
                           class="inline-flex items-center justify-center rounded-xl px-4 py-2.5 text-sm font-bold transition {{ $isFull ? 'bg-amber-50 border border-amber-200 text-amber-900 hover:bg-amber-100' : 'bg-indigo-600 text-white hover:bg-indigo-700 shadow-2xs' }}">
                            {{ $isFull ? 'Full · Join Waitlist →' : 'View & Register →' }}
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    @endif

    @if ($pastEvents->isNotEmpty())
        <section class="mt-12">
            <div class="flex items-center justify-between mb-3">
                <h2 class="text-sm font-bold uppercase tracking-wider text-slate-500">Past Events</h2>
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
                @foreach ($pastEvents as $event)
                    <article class="rounded-2xl border border-slate-200/80 bg-slate-100/70 p-5">
                        <div class="flex items-center justify-between gap-2">
                            <span class="inline-flex items-center rounded-full bg-slate-300 text-slate-800 px-2.5 py-0.5 text-xs font-bold">
                                Ended
                            </span>
                            <span class="text-xs font-medium text-slate-500">{{ $event->formattedDate() }}</span>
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
