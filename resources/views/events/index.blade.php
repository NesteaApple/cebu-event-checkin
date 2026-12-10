@extends('layouts.app')

@section('title', 'Upcoming Events · Cebu Events')

@section('hero')
    <section class="relative overflow-hidden bg-[#080C54] text-white pb-16 pt-8 sm:pt-11"
             style="background-image: radial-gradient(circle at 82% 10%, rgba(75, 66, 232, 0.45), transparent 52%), radial-gradient(circle at 12% 90%, rgba(56, 189, 248, 0.16), transparent 45%);">
        <div class="max-w-5xl mx-auto px-4 sm:px-6">
            <div class="hero-stagger flex flex-col lg:flex-row lg:items-end lg:justify-between gap-6">
                <div class="hero-stagger max-w-xl">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="inline-flex items-center rounded-full bg-white/10 border border-white/15 px-3 py-1 text-xs font-semibold text-[#E6E3FA]">
                            Cebu Time · UTC+8
                        </span>
                        <span class="inline-flex items-center rounded-full bg-white/10 border border-white/15 px-3 py-1 text-xs font-semibold text-[#E6E3FA]">
                            Free Admission
                        </span>
                    </div>
                    <h1 class="mt-4 text-3xl sm:text-4xl font-bold tracking-tight leading-tight">
                        Upcoming Events in Cebu
                    </h1>
                    <p class="mt-2.5 text-sm sm:text-base text-indigo-100/90 leading-relaxed">
                        Reserve your seat in seconds, receive an instant QR event pass, and breeze through check-in at the door.
                    </p>
                </div>

                {{-- AirPortr-inspired 3-Step Visual Journey Pill Card (Balanced on Mobile & Tablet) --}}
                <div class="w-full max-w-md lg:w-auto rounded-3xl bg-white/10 backdrop-blur border border-white/15 px-4 sm:px-5 py-3.5 flex items-center justify-between gap-2 sm:gap-5">
                    <div class="flex flex-col items-center text-center gap-1 min-w-0">
                        <span class="inline-flex h-8 w-8 sm:h-9 sm:w-9 items-center justify-center rounded-full bg-white text-[#080C54]">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
                        </span>
                        <span class="text-[11px] font-semibold text-indigo-100 whitespace-nowrap">Pick Event</span>
                    </div>
                    <span class="h-px flex-1 lg:w-7 bg-white/25"></span>
                    <div class="flex flex-col items-center text-center gap-1 min-w-0">
                        <span class="inline-flex h-8 w-8 sm:h-9 sm:w-9 items-center justify-center rounded-full bg-[#4B42E8] text-white shadow-sm">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><path d="M14 14h3v3h-3z"/></svg>
                        </span>
                        <span class="text-[11px] font-semibold text-indigo-100 whitespace-nowrap">Get QR Pass</span>
                    </div>
                    <span class="h-px flex-1 lg:w-7 bg-white/25"></span>
                    <div class="flex flex-col items-center text-center gap-1 min-w-0">
                        <span class="inline-flex h-8 w-8 sm:h-9 sm:w-9 items-center justify-center rounded-full bg-emerald-400/20 border border-emerald-300/40 text-emerald-200">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M20 6 9 17l-5-5"/></svg>
                        </span>
                        <span class="text-[11px] font-semibold text-indigo-100 whitespace-nowrap">Door Scan</span>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('content')
    <div class="-mt-12 relative z-10">
        @if ($upcomingEvents->isEmpty())
            <div class="rounded-3xl border border-[#E4E2F2] bg-white p-10 text-center shadow-sm">
                <p class="text-[#64678A] font-medium">No upcoming events right now. Please check back soon!</p>
            </div>
        @else
            <div class="stagger-grid grid gap-5 md:grid-cols-2" data-tour="events-grid">
                @foreach ($upcomingEvents as $event)
                    @php
                        $spotsLeft = max(0, $event->capacity - $event->active_count);
                        $isFull = $spotsLeft === 0;
                        $percentFilled = $event->capacity > 0 ? min(100, (int) round(($event->active_count / $event->capacity) * 100)) : 100;
                        $barColor = $isFull ? 'bg-rose-500' : ($percentFilled >= 80 ? 'bg-amber-500' : 'bg-[#4B42E8]');
                    @endphp

                    <article class="group rounded-3xl border border-[#E4E2F2] bg-white p-6 shadow-sm hover:shadow-lg hover:shadow-indigo-950/5 hover:border-[#C5C0F0] transition flex flex-col justify-between">
                        <div>
                            <div class="flex items-start justify-between gap-3">
                                <div class="flex items-center gap-3">
                                    {{-- Pastel Lavender Date Tile --}}
                                    <div class="h-12 w-12 rounded-2xl bg-[#E6E3FA] text-[#080C54] flex flex-col items-center justify-center leading-none shrink-0">
                                        <span class="text-[10px] font-extrabold uppercase tracking-wider">
                                            {{ $event->starts_at->timezone('Asia/Manila')->format('M') }}
                                        </span>
                                        <span class="text-lg font-extrabold mt-0.5">
                                            {{ $event->starts_at->timezone('Asia/Manila')->format('j') }}
                                        </span>
                                    </div>

                                    <div class="flex flex-wrap items-center gap-1.5">
                                        <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-bold {{ $isFull ? 'bg-rose-100 text-rose-800' : 'bg-emerald-50 text-emerald-800 border border-emerald-200/70' }}">
                                            @if ($isFull)
                                                Full
                                            @else
                                                {{ $spotsLeft }} of {{ $event->capacity }} spots left
                                            @endif
                                        </span>

                                        @if ($event->isEventDay())
                                            <span class="inline-flex items-center rounded-full bg-[#E6E3FA] px-2.5 py-1 text-xs font-bold text-[#1E1B5E]">
                                                Today
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <h2 class="mt-4 text-xl font-extrabold text-[#111330] group-hover:text-[#4B42E8] transition tracking-tight">
                                <a href="{{ route('events.show', $event) }}">
                                    {{ $event->title }}
                                </a>
                            </h2>

                            <dl class="mt-3.5 space-y-2 text-sm text-[#64678A]">
                                <div class="flex items-center gap-2.5">
                                    <svg class="h-4 w-4 text-[#4B42E8] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
                                    <span class="font-medium text-[#111330]">{{ $event->formattedDate() }} · {{ $event->formattedTimeRange() }}</span>
                                </div>
                                <div class="flex items-start gap-2.5">
                                    <svg class="h-4 w-4 text-[#4B42E8] shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                                    <span>{{ $event->venue }}</span>
                                </div>
                            </dl>

                            <div class="mt-4">
                                <div class="h-1.5 w-full rounded-full bg-[#F0EEF9] overflow-hidden">
                                    <div class="h-full rounded-full {{ $barColor }}" style="width: {{ $percentFilled }}%"></div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-5 pt-4 border-t border-[#F0EEF9] flex items-center justify-between gap-3">
                            <span class="text-xs font-semibold text-[#64678A]">{{ $isFull ? 'Waitlist Open' : 'Free QR Pass' }}</span>
                            <a href="{{ route('events.show', $event) }}"
                               class="btn-lift inline-flex items-center justify-center gap-1.5 rounded-full px-5 py-2.5 text-sm font-bold {{ $isFull ? 'bg-amber-50 border border-amber-300 text-amber-900 hover:bg-amber-100' : 'bg-[#4B42E8] text-white hover:bg-[#3D34D6] shadow-xs' }}">
                                <span>{{ $isFull ? 'Full · Join Waitlist' : 'Register Now' }}</span>
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif

        @if ($pastEvents->isNotEmpty())
            <section class="mt-12">
                <h2 class="text-xs font-bold uppercase tracking-wider text-[#64678A] mb-3 px-1">Past Events</h2>
                <div class="grid gap-4 sm:grid-cols-2">
                    @foreach ($pastEvents as $event)
                        <article class="rounded-3xl border border-[#E4E2F2] bg-white/70 p-5">
                            <div class="flex items-center justify-between gap-2">
                                <span class="inline-flex items-center rounded-full bg-slate-200 text-slate-700 px-3 py-0.5 text-xs font-bold">
                                    Ended
                                </span>
                                <span class="text-xs font-semibold text-[#64678A]">{{ $event->formattedDate() }}</span>
                            </div>
                            <h3 class="mt-2.5 font-bold text-[#111330]">{{ $event->title }}</h3>
                            <p class="mt-1 text-xs text-[#64678A]">
                                {{ $event->formattedTimeRange() }} · {{ $event->venue }}
                            </p>
                        </article>
                    @endforeach
                </div>
            </section>
        @endif
    </div>
@endsection
