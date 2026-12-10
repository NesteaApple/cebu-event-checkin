@extends('layouts.app')

@section('title', $event->title . ' · Cebu Event Check-in')

@section('content')
    <div class="mb-4">
        <a href="{{ route('events.index') }}" class="inline-flex items-center gap-1 text-sm font-medium text-indigo-600 hover:text-indigo-800">
            ← Back to all events
        </a>
    </div>

    <div class="grid gap-6 lg:grid-cols-5">
        {{-- Event Info Card --}}
        <section class="lg:col-span-3 rounded-2xl border border-slate-200 bg-white p-5 sm:p-7 shadow-xs">
            <div class="flex flex-wrap items-center gap-2">
                @if ($hasEnded)
                    <span class="inline-flex items-center rounded-full bg-slate-200 text-slate-800 px-3 py-1 text-xs font-bold">
                        Ended
                    </span>
                @elseif ($isClosed)
                    <span class="inline-flex items-center rounded-full bg-slate-200 text-slate-800 px-3 py-1 text-xs font-bold">
                        Registration Closed
                    </span>
                @elseif ($isFull)
                    <span class="inline-flex items-center rounded-full bg-rose-100 text-rose-800 px-3 py-1 text-xs font-bold">
                        Full
                    </span>
                @else
                    <span class="inline-flex items-center rounded-full bg-emerald-100 text-emerald-800 px-3 py-1 text-xs font-bold">
                        {{ $spotsLeft }} of {{ $event->capacity }} spots left
                    </span>
                @endif

                <span class="inline-flex items-center rounded-full bg-indigo-50 text-indigo-700 px-3 py-1 text-xs font-semibold">
                    Free Event
                </span>
            </div>

            <h1 class="mt-3 text-2xl sm:text-3xl font-extrabold tracking-tight text-slate-900">
                {{ $event->title }}
            </h1>

            <dl class="mt-5 grid gap-3 sm:grid-cols-2 rounded-xl bg-slate-50 border border-slate-200/80 p-4 text-sm">
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wider text-slate-500">Date</dt>
                    <dd class="mt-0.5 font-semibold text-slate-900">{{ $event->formattedDate() }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase tracking-wider text-slate-500">Time (Cebu)</dt>
                    <dd class="mt-0.5 font-semibold text-slate-900">{{ $event->formattedTimeRange() }}</dd>
                </div>
                <div class="sm:col-span-2">
                    <dt class="text-xs font-semibold uppercase tracking-wider text-slate-500">Venue</dt>
                    <dd class="mt-0.5 font-semibold text-slate-900">{{ $event->venue }}</dd>
                </div>
            </dl>

            <div class="mt-6">
                <h2 class="text-sm font-bold uppercase tracking-wider text-slate-500">About this event</h2>
                <p class="mt-2 text-slate-700 leading-relaxed whitespace-pre-line">{{ $event->description }}</p>
            </div>
        </section>

        {{-- Registration Card --}}
        <section class="lg:col-span-2 rounded-2xl border border-slate-200 bg-white p-5 sm:p-6 shadow-xs h-fit">
            <h2 class="text-lg font-bold text-slate-900">Register for this event</h2>

            @if ($hasEnded)
                <div class="mt-4 rounded-xl border border-slate-200 bg-slate-50 p-4 text-sm text-slate-700">
                    <strong>Ended:</strong> This event has already taken place and is no longer accepting registrations.
                </div>
                <button type="button" disabled
                        class="mt-4 w-full rounded-xl bg-slate-200 px-4 py-3 text-sm font-bold text-slate-500 cursor-not-allowed">
                    Registration Ended
                </button>
            @elseif ($isClosed)
                <div class="mt-4 rounded-xl border border-slate-200 bg-slate-50 p-4 text-sm text-slate-700">
                    <strong>Closed:</strong> Registration for this event is closed.
                </div>
                <button type="button" disabled
                        class="mt-4 w-full rounded-xl bg-slate-200 px-4 py-3 text-sm font-bold text-slate-500 cursor-not-allowed">
                    Registration Closed
                </button>
            @elseif ($isFull)
                <div class="mt-4 rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-900">
                    <p class="font-bold">Full — 0 of {{ $event->capacity }} spots left</p>
                    <p class="mt-1 text-rose-800">All confirmed seats are taken. You can join the waitlist below and get notified if a spot opens.</p>
                </div>
                <button type="button" disabled
                        class="mt-4 w-full rounded-xl bg-slate-200 px-4 py-3 text-sm font-bold text-slate-500 cursor-not-allowed">
                    Register (Event Full)
                </button>

                <div class="mt-6 pt-5 border-t border-slate-200">
                    <h3 class="text-base font-bold text-slate-900">Join the Waitlist</h3>
                    <p class="mt-1 text-xs text-slate-500">
                        You'll get a waitlist position number. Waitlisted passes do not include an active QR ticket until promoted by staff.
                    </p>

                    @if ($errors->has('event'))
                        <div class="mt-3 rounded-xl border border-rose-300 bg-rose-50 px-4 py-3 text-sm text-rose-900" role="alert">
                            {{ $errors->first('event') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('events.waitlist', $event) }}" class="mt-4 space-y-4" novalidate>
                        @csrf

                        <div>
                            <label for="wl_full_name" class="block text-sm font-semibold text-slate-800">Full Name</label>
                            <input id="wl_full_name" name="full_name" type="text" required
                                   value="{{ old('full_name') }}"
                                   placeholder="e.g. Juan Dela Cruz"
                                   class="mt-1.5 block w-full rounded-xl border px-3.5 py-2.5 text-sm shadow-xs focus:outline-none focus:ring-2 focus:ring-amber-500 {{ $errors->has('full_name') ? 'border-rose-400 bg-rose-50/40' : 'border-slate-300 bg-white' }}">
                            @error('full_name')
                                <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="wl_email" class="block text-sm font-semibold text-slate-800">Email Address</label>
                            <input id="wl_email" name="email" type="email" required
                                   value="{{ old('email') }}"
                                   placeholder="e.g. juan@example.com"
                                   class="mt-1.5 block w-full rounded-xl border px-3.5 py-2.5 text-sm shadow-xs focus:outline-none focus:ring-2 focus:ring-amber-500 {{ $errors->has('email') ? 'border-rose-400 bg-rose-50/40' : 'border-slate-300 bg-white' }}">
                            @error('email')
                                <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="wl_mobile" class="block text-sm font-semibold text-slate-800">Philippine Mobile Number</label>
                            <input id="wl_mobile" name="mobile" type="tel" required
                                   value="{{ old('mobile') }}"
                                   placeholder="09171234567"
                                   inputmode="numeric"
                                   class="mt-1.5 block w-full rounded-xl border px-3.5 py-2.5 text-sm shadow-xs focus:outline-none focus:ring-2 focus:ring-amber-500 {{ $errors->has('mobile') ? 'border-rose-400 bg-rose-50/40' : 'border-slate-300 bg-white' }}">
                            <p class="mt-1 text-xs text-slate-500">11 digits starting with 09</p>
                            @error('mobile')
                                <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <button type="submit"
                                class="w-full rounded-xl bg-amber-500 px-4 py-3 text-sm font-bold text-slate-950 shadow-xs hover:bg-amber-400 transition cursor-pointer">
                            Join Waitlist
                        </button>
                    </form>
                </div>
            @else
                <p class="mt-1 text-xs text-slate-500">
                    All fields are required. You'll get your QR ticket immediately.
                </p>

                @if ($errors->has('event'))
                    <div class="mt-4 rounded-xl border border-rose-300 bg-rose-50 px-4 py-3 text-sm text-rose-900" role="alert">
                        {{ $errors->first('event') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('events.register', $event) }}" class="mt-4 space-y-4" novalidate>
                    @csrf

                    <div>
                        <label for="full_name" class="block text-sm font-semibold text-slate-800">
                            Full Name
                        </label>
                        <input id="full_name" name="full_name" type="text" required
                               value="{{ old('full_name') }}"
                               placeholder="e.g. Juan Dela Cruz"
                               autocomplete="name"
                               class="mt-1.5 block w-full rounded-xl border px-3.5 py-2.5 text-sm shadow-xs focus:outline-none focus:ring-2 focus:ring-indigo-500 {{ $errors->has('full_name') ? 'border-rose-400 bg-rose-50/40' : 'border-slate-300 bg-white' }}">
                        @error('full_name')
                            <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-semibold text-slate-800">
                            Email Address
                        </label>
                        <input id="email" name="email" type="email" required
                               value="{{ old('email') }}"
                               placeholder="e.g. juan@example.com"
                               autocomplete="email"
                               class="mt-1.5 block w-full rounded-xl border px-3.5 py-2.5 text-sm shadow-xs focus:outline-none focus:ring-2 focus:ring-indigo-500 {{ $errors->has('email') ? 'border-rose-400 bg-rose-50/40' : 'border-slate-300 bg-white' }}">
                        @error('email')
                            <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="mobile" class="block text-sm font-semibold text-slate-800">
                            Philippine Mobile Number
                        </label>
                        <input id="mobile" name="mobile" type="tel" required
                               value="{{ old('mobile') }}"
                               placeholder="09171234567"
                               inputmode="numeric"
                               autocomplete="tel"
                               class="mt-1.5 block w-full rounded-xl border px-3.5 py-2.5 text-sm shadow-xs focus:outline-none focus:ring-2 focus:ring-indigo-500 {{ $errors->has('mobile') ? 'border-rose-400 bg-rose-50/40' : 'border-slate-300 bg-white' }}">
                        <p class="mt-1 text-xs text-slate-500">11 digits starting with 09</p>
                        @error('mobile')
                            <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit"
                            class="w-full rounded-xl bg-indigo-600 px-4 py-3 text-sm font-bold text-white shadow-xs hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition cursor-pointer">
                        Register &amp; Get QR Ticket
                    </button>
                </form>
            @endif
        </section>
    </div>
@endsection
