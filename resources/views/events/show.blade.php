@extends('layouts.app')

@section('title', $event->title . ' · Cebu Events')

@section('hero')
    <section class="relative overflow-hidden bg-[#080C54] text-white pb-16 pt-6 sm:pt-9"
             style="background-image: radial-gradient(circle at 82% 10%, rgba(75, 66, 232, 0.45), transparent 52%);">
        <div class="hero-stagger max-w-5xl mx-auto px-4 sm:px-6">
            <a href="{{ route('events.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-indigo-200 hover:text-white transition">
                ← Back to all events
            </a>

            <div class="mt-4 flex flex-wrap items-center gap-2">
                @if ($hasEnded)
                    <span class="inline-flex items-center rounded-full bg-white/15 px-3 py-1 text-xs font-bold text-white">Ended</span>
                @elseif ($isClosed)
                    <span class="inline-flex items-center rounded-full bg-white/15 px-3 py-1 text-xs font-bold text-white">Registration Closed</span>
                @elseif ($isFull)
                    <span class="inline-flex items-center rounded-full bg-rose-500/30 border border-rose-300/40 px-3 py-1 text-xs font-bold text-rose-100">Full</span>
                @else
                    <span class="inline-flex items-center rounded-full bg-emerald-400/20 border border-emerald-300/40 px-3 py-1 text-xs font-bold text-emerald-100">
                        {{ $spotsLeft }} of {{ $event->capacity }} spots left
                    </span>
                @endif
                <span class="inline-flex items-center rounded-full bg-[#E6E3FA]/15 px-3 py-1 text-xs font-semibold text-[#E6E3FA]">
                    Free Event
                </span>
            </div>

            <h1 class="mt-3 text-2xl sm:text-4xl font-extrabold tracking-tight">
                {{ $event->title }}
            </h1>
            <p class="mt-2 text-sm text-indigo-200">
                {{ $event->formattedDate() }} · {{ $event->formattedTimeRange() }} · {{ $event->venue }}
            </p>
        </div>
    </section>
@endsection

@section('content')
    <div class="-mt-10 relative z-10 grid gap-6 lg:grid-cols-5">
        {{-- Event Details Elevated White Sheet (2nd on mobile so phone users can register immediately!) --}}
        <section class="order-2 lg:order-1 lg:col-span-3 min-w-0 rounded-3xl border border-[#E4E2F2] bg-white p-5 sm:p-8 shadow-sm h-fit">
            <h2 class="text-xs font-bold uppercase tracking-wider text-[#64678A]">Schedule &amp; Venue</h2>

            <dl class="mt-4 space-y-3">
                <div class="flex items-center gap-3.5 rounded-2xl bg-[#F7F6FC] border border-[#EAE8F6] px-4 py-3.5">
                    <span class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-[#E6E3FA] text-[#4B42E8] shrink-0">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
                    </span>
                    <div>
                        <dt class="text-[11px] font-bold uppercase tracking-wider text-[#64678A]">Date &amp; Time (Cebu)</dt>
                        <dd class="text-sm font-bold text-[#111330]">{{ $event->formattedDate() }} · {{ $event->formattedTimeRange() }}</dd>
                    </div>
                </div>

                <div class="flex items-center gap-3.5 rounded-2xl bg-[#F7F6FC] border border-[#EAE8F6] px-4 py-3.5">
                    <span class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-[#E6E3FA] text-[#4B42E8] shrink-0">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                    </span>
                    <div>
                        <dt class="text-[11px] font-bold uppercase tracking-wider text-[#64678A]">Venue</dt>
                        <dd class="text-sm font-bold text-[#111330]">{{ $event->venue }}</dd>
                    </div>
                </div>
            </dl>

            <div class="mt-6 pt-6 border-t border-[#F0EEF9]">
                <h2 class="text-xs font-bold uppercase tracking-wider text-[#64678A]">About this event</h2>
                <p class="mt-2.5 text-sm sm:text-base text-[#3A3D5C] leading-relaxed whitespace-pre-line">{{ $event->description }}</p>
            </div>

            <div class="mt-6 pt-6 border-t border-[#F0EEF9]">
                <div class="flex items-center justify-between text-xs font-semibold text-[#64678A] mb-2">
                    <span>Seat Availability</span>
                    <span class="font-bold text-[#111330]">{{ $activeCount }} / {{ $event->capacity }} reserved</span>
                </div>
                @php
                    $fillPct = $event->capacity > 0 ? min(100, (int) round(($activeCount / $event->capacity) * 100)) : 100;
                @endphp
                <div class="h-2 w-full rounded-full bg-[#F0EEF9] overflow-hidden">
                    <div class="h-full rounded-full {{ $isFull ? 'bg-rose-500' : 'bg-[#4B42E8]' }}" style="width: {{ $fillPct }}%"></div>
                </div>
                <div class="mt-4 flex flex-wrap gap-2">
                    <span class="inline-flex items-center rounded-full bg-[#F3F2FA] px-3 py-1 text-xs font-semibold text-[#4B4E6D]">✓ Instant Mobile QR Pass</span>
                    <span class="inline-flex items-center rounded-full bg-[#F3F2FA] px-3 py-1 text-xs font-semibold text-[#4B4E6D]">✓ Free Admission</span>
                    <span class="inline-flex items-center rounded-full bg-[#F3F2FA] px-3 py-1 text-xs font-semibold text-[#4B4E6D]">✓ Self-Service Ticket Lookup</span>
                </div>
            </div>
        </section>

        {{-- AirPortr-style Pill Form Registration Sheet (1st on mobile/tablet for zero-scroll signup!) --}}
        <section class="order-1 lg:order-2 lg:col-span-2 min-w-0 rounded-3xl border border-[#E4E2F2] bg-white p-5 sm:p-7 shadow-md shadow-indigo-950/5 h-fit" data-tour="registration-card">
            <h2 class="text-xl font-extrabold text-[#111330] tracking-tight">Reserve your pass</h2>

            @if ($hasEnded)
                <div class="mt-4 rounded-2xl border border-[#E4E2F2] bg-[#F7F6FC] p-4 text-sm text-[#4B4E6D]">
                    <strong>Ended:</strong> This event has already taken place and is no longer accepting registrations.
                </div>
                <button type="button" disabled
                        class="mt-4 w-full rounded-full bg-slate-200 px-5 py-3.5 text-sm font-bold text-slate-500 cursor-not-allowed">
                    Registration Ended
                </button>
            @elseif ($isClosed)
                <div class="mt-4 rounded-2xl border border-[#E4E2F2] bg-[#F7F6FC] p-4 text-sm text-[#4B4E6D]">
                    <strong>Closed:</strong> Registration for this event is closed.
                </div>
                <button type="button" disabled
                        class="mt-4 w-full rounded-full bg-slate-200 px-5 py-3.5 text-sm font-bold text-slate-500 cursor-not-allowed">
                    Registration Closed
                </button>
            @elseif ($isFull)
                <div class="mt-4 rounded-2xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-900">
                    <p class="font-bold">Full — 0 of {{ $event->capacity }} spots left</p>
                    <p class="mt-1 text-xs text-rose-800 leading-relaxed">All confirmed seats are taken. Join the waitlist below to be first in line when a spot opens.</p>
                </div>
                <button type="button" disabled
                        class="mt-4 w-full rounded-full bg-slate-200 px-5 py-3 text-sm font-bold text-slate-500 cursor-not-allowed">
                    Register (Event Full)
                </button>

                <div class="mt-6 pt-5 border-t border-[#F0EEF9]">
                    <h3 class="text-base font-extrabold text-[#111330]">Join the Waitlist</h3>
                    <p class="mt-1 text-xs text-[#64678A]">
                        You'll get a waitlist position number (no active QR until promoted by staff).
                    </p>

                    @if ($errors->has('event'))
                        <div class="mt-3 rounded-2xl border border-rose-300 bg-rose-50 px-4 py-3 text-sm text-rose-900" role="alert">
                            {{ $errors->first('event') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('events.waitlist', $event) }}" class="mt-4 space-y-3.5" novalidate>
                        @csrf

                        <div>
                            <label for="wl_full_name" class="sr-only">Full Name</label>
                            <div class="relative">
                                <span class="pointer-events-none absolute inset-y-0 left-4 flex items-center text-[#4B42E8]">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                                </span>
                                <input id="wl_full_name" name="full_name" type="text" required value="{{ old('full_name') }}"
                                       placeholder="Full Name (e.g. Juan Dela Cruz)"
                                       class="block w-full rounded-full border pl-11 pr-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#4B42E8] {{ $errors->has('full_name') ? 'border-rose-400 bg-rose-50/40' : 'border-[#E4E2F2] bg-white' }}">
                            </div>
                            @error('full_name')
                                <p class="mt-1.5 pl-3 text-xs font-medium text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="wl_email" class="sr-only">Email Address</label>
                            <div class="relative">
                                <span class="pointer-events-none absolute inset-y-0 left-4 flex items-center text-[#4B42E8]">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 7L2 7"/></svg>
                                </span>
                                <input id="wl_email" name="email" type="email" required value="{{ old('email') }}"
                                       placeholder="Email Address (e.g. juan@example.com)"
                                       class="block w-full rounded-full border pl-11 pr-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#4B42E8] {{ $errors->has('email') ? 'border-rose-400 bg-rose-50/40' : 'border-[#E4E2F2] bg-white' }}">
                            </div>
                            @error('email')
                                <p class="mt-1.5 pl-3 text-xs font-medium text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="wl_mobile" class="sr-only">Philippine Mobile Number</label>
                            <div class="relative">
                                <span class="pointer-events-none absolute inset-y-0 left-4 flex items-center text-[#4B42E8]">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="5" y="2" width="14" height="20" rx="2"/><path d="M12 18h.01"/></svg>
                                </span>
                                <input id="wl_mobile" name="mobile" type="tel" required value="{{ old('mobile') }}"
                                       placeholder="Mobile (09171234567)"
                                       inputmode="numeric"
                                       class="block w-full rounded-full border pl-11 pr-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#4B42E8] {{ $errors->has('mobile') ? 'border-rose-400 bg-rose-50/40' : 'border-[#E4E2F2] bg-white' }}">
                            </div>
                            @error('mobile')
                                <p class="mt-1.5 pl-3 text-xs font-medium text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <button type="submit"
                                class="w-full rounded-full bg-amber-500 px-5 py-3.5 text-sm font-bold text-[#111330] shadow-xs hover:bg-amber-400 transition cursor-pointer">
                            Join Waitlist
                        </button>
                    </form>
                </div>
            @else
                <p class="mt-1 text-xs text-[#64678A]">
                    Enter your details below to receive your instant QR pass.
                </p>

                @if ($errors->has('event'))
                    <div class="mt-4 rounded-2xl border border-rose-300 bg-rose-50 px-4 py-3 text-sm text-rose-900" role="alert">
                        {{ $errors->first('event') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('events.register', $event) }}" class="mt-5 space-y-3.5" novalidate>
                    @csrf

                    <div>
                        <label for="full_name" class="block pl-3 text-xs font-bold text-[#111330] mb-1">Full Name</label>
                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-4 flex items-center text-[#4B42E8]">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                            </span>
                            <input id="full_name" name="full_name" type="text" required value="{{ old('full_name') }}"
                                   placeholder="e.g. Juan Dela Cruz" autocomplete="name"
                                   class="block w-full rounded-full border pl-11 pr-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#4B42E8] {{ $errors->has('full_name') ? 'border-rose-400 bg-rose-50/40' : 'border-[#E4E2F2] bg-white' }}">
                        </div>
                        @error('full_name')
                            <p class="mt-1.5 pl-3 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="email" class="block pl-3 text-xs font-bold text-[#111330] mb-1">Email Address</label>
                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-4 flex items-center text-[#4B42E8]">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 7L2 7"/></svg>
                            </span>
                            <input id="email" name="email" type="email" required value="{{ old('email') }}"
                                   placeholder="e.g. juan@example.com" autocomplete="email"
                                   class="block w-full rounded-full border pl-11 pr-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#4B42E8] {{ $errors->has('email') ? 'border-rose-400 bg-rose-50/40' : 'border-[#E4E2F2] bg-white' }}">
                        </div>
                        @error('email')
                            <p class="mt-1.5 pl-3 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="mobile" class="block pl-3 text-xs font-bold text-[#111330] mb-1">Philippine Mobile Number</label>
                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-4 flex items-center text-[#4B42E8]">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="5" y="2" width="14" height="20" rx="2"/><path d="M12 18h.01"/></svg>
                            </span>
                            <input id="mobile" name="mobile" type="tel" required value="{{ old('mobile') }}"
                                   placeholder="09171234567" inputmode="numeric" autocomplete="tel"
                                   class="block w-full rounded-full border pl-11 pr-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#4B42E8] {{ $errors->has('mobile') ? 'border-rose-400 bg-rose-50/40' : 'border-[#E4E2F2] bg-white' }}">
                        </div>
                        <p class="mt-1 pl-3 text-[11px] text-[#64678A]">11 digits starting with 09</p>
                        @error('mobile')
                            <p class="mt-1 pl-3 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit"
                            class="mt-2 w-full rounded-full bg-[#4B42E8] px-5 py-3.5 text-sm font-bold text-white shadow-sm hover:bg-[#3D34D6] focus:outline-none focus:ring-2 focus:ring-[#4B42E8] focus:ring-offset-2 transition cursor-pointer">
                        Register &amp; Get QR Ticket
                    </button>
                </form>
            @endif
        </section>
    </div>
@endsection
