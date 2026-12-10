@extends('layouts.app')

@section('title', 'Door Check-in · Staff')

@section('content')
    <div class="max-w-2xl mx-auto space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h1 class="text-2xl font-extrabold tracking-tight text-slate-900">Door Check-in</h1>
                <p class="text-sm text-slate-600">Select an event, then type or scan the attendee's ticket code.</p>
            </div>

            @if ($selectedEvent)
                <div id="live-counter"
                     class="inline-flex items-center gap-2 rounded-xl border border-indigo-200 bg-indigo-50 px-4 py-2 text-sm font-bold text-indigo-900">
                    <span id="checked-in-count">{{ $counts['checked_in'] }}</span>
                    <span class="text-indigo-400">/</span>
                    <span id="registered-count">{{ $counts['registered'] }}</span>
                    <span class="font-medium text-indigo-700">checked in</span>
                </div>
            @endif
        </div>

        @if ($events->isEmpty())
            <div class="rounded-2xl border border-slate-200 bg-white p-6 text-center text-slate-600">
                No events found in the database.
            </div>
        @else
            {{-- Event Selector --}}
            <form method="GET" action="{{ route('staff.checkin.index') }}" class="rounded-2xl border border-slate-200 bg-white p-5 shadow-xs">
                <label for="event_selector" class="block text-xs font-bold uppercase tracking-wider text-slate-500">
                    Active Event
                </label>
                <div class="mt-2 flex flex-col sm:flex-row gap-3">
                    <select id="event_selector" name="event_id" onchange="this.form.submit()"
                            class="flex-1 rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm font-semibold text-slate-900 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        @foreach ($events as $ev)
                            <option value="{{ $ev->id }}" @selected($selectedEvent && $selectedEvent->id === $ev->id)>
                                {{ $ev->title }} — {{ $ev->formattedDate() }} ({{ strtoupper($ev->status) }})
                            </option>
                        @endforeach
                    </select>
                    @if ($selectedEvent)
                        <a href="{{ route('staff.attendees.index', $selectedEvent) }}"
                           class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-slate-50 px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-100 transition">
                            View Attendee List
                        </a>
                    @endif
                </div>

                @if ($selectedEvent && ! $selectedEvent->isEventDay())
                    <p class="mt-3 rounded-lg bg-amber-50 border border-amber-200 px-3 py-2 text-xs font-medium text-amber-900">
                        Notice: This event is scheduled for <strong>{{ $selectedEvent->formattedDate() }}</strong>. Check-in is only enabled on the event day.
                    </p>
                @endif
            </form>

            {{-- Check-in Result Banner (Color + Icon + Clear Text) --}}
            @php
                $bannerClasses = match($lastResult['color'] ?? null) {
                    'green' => 'border-emerald-500 bg-emerald-50 text-emerald-950',
                    'yellow' => 'border-amber-500 bg-amber-50 text-amber-950',
                    'red' => 'border-rose-500 bg-rose-50 text-rose-950',
                    default => 'hidden',
                };
                $badgeClasses = match($lastResult['color'] ?? null) {
                    'green' => 'bg-emerald-600 text-white',
                    'yellow' => 'bg-amber-500 text-slate-950',
                    'red' => 'bg-rose-600 text-white',
                    default => '',
                };
                $iconSymbol = match($lastResult['color'] ?? null) {
                    'green' => '✓',
                    'yellow' => '!',
                    'red' => '✕',
                    default => '',
                };
            @endphp

            <div id="result-banner"
                 class="rounded-2xl border-2 p-5 shadow-xs transition {{ $bannerClasses }}"
                 role="status" aria-live="assertive">
                <div class="flex items-start gap-4">
                    <span id="result-icon"
                          class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-full text-xl font-extrabold {{ $badgeClasses }}">
                        {{ $iconSymbol }}
                    </span>
                    <div class="min-w-0 flex-1">
                        <p id="result-headline" class="text-xl font-extrabold tracking-tight">
                            {{ $lastResult['headline'] ?? '' }}
                        </p>
                        <p id="result-detail" class="mt-1 text-sm font-medium opacity-90">
                            {{ $lastResult['detail'] ?? '' }}
                        </p>
                        <p id="result-code" class="mt-2 font-mono text-xs opacity-75">
                            @if (!empty($lastResult['ticket_code']))
                                Code: {{ $lastResult['ticket_code'] }}
                            @endif
                        </p>
                    </div>
                </div>
            </div>

            {{-- Manual / USB Scanner Input Card --}}
            @if ($selectedEvent)
                <form id="checkin-form" method="POST" action="{{ route('staff.checkin.scan') }}"
                      class="rounded-2xl border border-slate-200 bg-white p-5 sm:p-6 shadow-xs space-y-4">
                    @csrf
                    <input type="hidden" name="event_id" id="checkin-event-id" value="{{ $selectedEvent->id }}">

                    <div>
                        <label for="ticket_code" class="block text-sm font-bold text-slate-800">
                            Ticket Code
                        </label>
                        <div class="mt-2 flex flex-col sm:flex-row gap-3">
                            <input id="ticket_code" name="ticket_code" type="text" required autofocus
                                   autocomplete="off"
                                   placeholder="Scan or type ticket code (e.g. CDM-...)"
                                   class="flex-1 rounded-xl border border-slate-300 px-4 py-3 font-mono text-base uppercase shadow-xs focus:outline-none focus:ring-2 focus:ring-indigo-500">
                            <button type="submit" id="checkin-submit"
                                    class="rounded-xl bg-indigo-600 px-6 py-3 text-sm font-bold text-white shadow-xs hover:bg-indigo-700 transition cursor-pointer">
                                Check In
                            </button>
                        </div>
                        @error('ticket_code')
                            <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                        <p class="mt-2 text-xs text-slate-500">
                            Tip: USB or Bluetooth QR scanners that type into this box and press Enter work automatically.
                        </p>
                    </div>
                </form>

                {{-- Session Recent Scans --}}
                <section id="recent-scans-box" class="hidden rounded-2xl border border-slate-200 bg-white p-5 shadow-xs">
                    <h2 class="text-xs font-bold uppercase tracking-wider text-slate-500 mb-3">Recent Scans</h2>
                    <ul id="recent-scans-list" class="divide-y divide-slate-100 text-sm"></ul>
                </section>
            @endif
        @endif
    </div>
@endsection

@push('scripts')
<script>
    const form = document.getElementById('checkin-form');
    const codeInput = document.getElementById('ticket_code');
    const submitBtn = document.getElementById('checkin-submit');
    const banner = document.getElementById('result-banner');
    const iconEl = document.getElementById('result-icon');
    const headlineEl = document.getElementById('result-headline');
    const detailEl = document.getElementById('result-detail');
    const codeEl = document.getElementById('result-code');
    const checkedInCountEl = document.getElementById('checked-in-count');
    const registeredCountEl = document.getElementById('registered-count');
    const recentBox = document.getElementById('recent-scans-box');
    const recentList = document.getElementById('recent-scans-list');

    const colorStyles = {
        green: {
            banner: 'rounded-2xl border-2 p-5 shadow-xs transition border-emerald-500 bg-emerald-50 text-emerald-950',
            icon: 'inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-full text-xl font-extrabold bg-emerald-600 text-white',
            symbol: '✓',
            pill: 'bg-emerald-100 text-emerald-800',
        },
        yellow: {
            banner: 'rounded-2xl border-2 p-5 shadow-xs transition border-amber-500 bg-amber-50 text-amber-950',
            icon: 'inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-full text-xl font-extrabold bg-amber-500 text-slate-950',
            symbol: '!',
            pill: 'bg-amber-100 text-amber-900',
        },
        red: {
            banner: 'rounded-2xl border-2 p-5 shadow-xs transition border-rose-500 bg-rose-50 text-rose-950',
            icon: 'inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-full text-xl font-extrabold bg-rose-600 text-white',
            symbol: '✕',
            pill: 'bg-rose-100 text-rose-800',
        },
    };

    function renderResult(data) {
        const style = colorStyles[data.color] || colorStyles.red;
        banner.className = style.banner;
        iconEl.className = style.icon;
        iconEl.textContent = style.symbol;
        headlineEl.textContent = data.headline;
        detailEl.textContent = data.detail;
        codeEl.textContent = data.ticket_code ? `Code: ${data.ticket_code}` : '';

        if (data.counts && checkedInCountEl && registeredCountEl) {
            checkedInCountEl.textContent = data.counts.checked_in;
            registeredCountEl.textContent = data.counts.registered;
        }

        if (recentBox && recentList) {
            recentBox.classList.remove('hidden');
            const li = document.createElement('li');
            li.className = 'py-2.5 flex items-center justify-between gap-3';
            const left = document.createElement('div');
            const nameStrong = document.createElement('span');
            nameStrong.className = 'font-semibold text-slate-900';
            nameStrong.textContent = data.attendee_name || data.ticket_code || 'Unknown';
            const codeSpan = document.createElement('span');
            codeSpan.className = 'ml-2 font-mono text-xs text-slate-500';
            codeSpan.textContent = data.ticket_code || '';
            left.appendChild(nameStrong);
            left.appendChild(codeSpan);

            const pill = document.createElement('span');
            pill.className = `shrink-0 rounded-full px-2.5 py-0.5 text-xs font-bold ${style.pill}`;
            pill.textContent = data.headline;

            li.appendChild(left);
            li.appendChild(pill);
            recentList.prepend(li);
            while (recentList.children.length > 8) {
                recentList.removeChild(recentList.lastChild);
            }
        }
    }

    if (form) {
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            const code = codeInput.value.trim();
            if (!code) {
                codeInput.focus();
                return;
            }

            submitBtn.disabled = true;
            submitBtn.textContent = 'Checking...';

            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                    body: JSON.stringify({
                        event_id: document.getElementById('checkin-event-id').value,
                        ticket_code: code,
                    }),
                });

                if (response.status === 429) {
                    renderResult({
                        color: 'red',
                        headline: 'Too many requests',
                        detail: 'Please wait a moment before scanning again.',
                        ticket_code: code,
                    });
                } else {
                    const data = await response.json();
                    renderResult(data);
                }
            } catch (_) {
                form.submit();
            } finally {
                submitBtn.disabled = false;
                submitBtn.textContent = 'Check In';
                codeInput.value = '';
                codeInput.focus();
            }
        });
    }
</script>
@endpush
