@extends('layouts.staff')

@section('title', 'Door Check-in · Cebu Events Staff')

@section('content')
    @php
        $progressPct = ($counts['registered'] ?? 0) > 0
            ? min(100, (int) round(($counts['checked_in'] / $counts['registered']) * 100))
            : 0;
    @endphp

    <div class="space-y-6">
        {{-- Top Title & Live Progress Pill --}}
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-[#111330]">Door Check-in</h1>
                <p class="mt-1 text-sm text-[#64678A]">Select an active event, then scan QR passes with your camera or enter a code.</p>
            </div>

            @if ($selectedEvent)
                <div id="live-counter"
                     class="inline-flex items-center gap-2.5 rounded-full bg-white border border-[#E4E2F2] px-4 py-2 text-sm font-bold text-[#080C54] shadow-2xs self-start">
                    <span class="h-2.5 w-2.5 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span>
                        <span id="checked-in-count" class="text-emerald-700">{{ $counts['checked_in'] }}</span>
                        <span class="text-[#9A9CB8] mx-0.5">/</span>
                        <span id="registered-count">{{ $counts['registered'] }}</span>
                        <span class="font-medium text-[#64678A] ml-1">checked in</span>
                    </span>
                </div>
            @endif
        </div>

        @if ($events->isEmpty())
            <div class="rounded-3xl border border-[#E4E2F2] bg-white p-10 text-center text-[#64678A]">
                No events found in the database.
            </div>
        @else
            {{-- Balanced 2-Column Door Station Layout (min-w-0 prevents mobile overflow) --}}
            <div class="grid gap-6 lg:grid-cols-12 items-start">

                {{-- Left Column (Primary Scanner + Input Station) --}}
                <div class="lg:col-span-7 min-w-0 space-y-5">
                    {{-- Active Event Selector + Arrival Progress --}}
                    <form method="GET" action="{{ route('staff.checkin.index') }}"
                          class="rounded-3xl border border-[#E4E2F2] bg-white p-4 sm:p-5 shadow-xs space-y-4 min-w-0" data-tour="checkin-event">
                        <div class="flex items-center justify-between gap-2">
                            <label for="event_selector" class="text-[11px] font-bold uppercase tracking-wider text-[#64678A]">
                                Active Event
                            </label>
                            @if ($selectedEvent)
                                <span id="checkin-pct-label" class="text-xs font-bold text-[#4B42E8]">{{ $progressPct }}% arrived</span>
                            @endif
                        </div>

                        <div class="flex flex-col sm:flex-row gap-2.5 min-w-0">
                            <select id="event_selector" name="event_id" onchange="this.form.submit()"
                                    class="w-full max-w-full sm:flex-1 min-w-0 truncate rounded-full border border-[#E4E2F2] bg-[#FAF9FE] px-4 py-3 text-sm font-bold text-[#111330] focus:outline-none focus:ring-2 focus:ring-[#4B42E8]">
                                @foreach ($events as $ev)
                                    <option value="{{ $ev->id }}" @selected($selectedEvent && $selectedEvent->id === $ev->id)>
                                        {{ $ev->title }} — {{ $ev->formattedDate() }} ({{ strtoupper($ev->status) }})
                                    </option>
                                @endforeach
                            </select>
                            @if ($selectedEvent)
                                <a href="{{ route('staff.attendees.index', $selectedEvent) }}"
                                   class="btn-lift inline-flex items-center justify-center gap-1.5 rounded-full border border-[#E4E2F2] bg-white px-4 py-3 text-xs font-bold text-[#111330] hover:bg-[#F3F2FA] whitespace-nowrap">
                                    <svg class="h-4 w-4 text-[#64678A]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                                    <span>Attendees</span>
                                </a>
                            @endif
                        </div>

                        @if ($selectedEvent)
                            <div class="h-2 w-full rounded-full bg-[#F0EEF9] overflow-hidden">
                                <div id="checkin-progress-bar" class="h-full rounded-full bg-emerald-500 transition-all duration-300" style="width: {{ $progressPct }}%"></div>
                            </div>
                        @endif

                        @if ($selectedEvent && ! $selectedEvent->isEventDay())
                            <p class="rounded-2xl bg-amber-50 border border-amber-200 px-4 py-2.5 text-xs font-semibold text-amber-900">
                                Notice: This event is scheduled for <strong>{{ $selectedEvent->formattedDate() }}</strong>. Check-in is only enabled on the event day.
                            </p>
                        @endif
                    </form>

                    {{-- Check-in Result Banner (Color + Icon + Clear Text + Pop-In Animation) --}}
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
                         class="rounded-3xl border-2 p-5 shadow-sm transition {{ $bannerClasses }}"
                         role="status" aria-live="assertive">
                        <div class="flex items-start gap-4">
                            <span id="result-icon"
                                  class="inline-flex h-12 w-12 shrink-0 items-center justify-center rounded-full text-xl font-bold {{ $badgeClasses }}">
                                {{ $iconSymbol }}
                            </span>
                            <div class="min-w-0 flex-1">
                                <p id="result-headline" class="text-xl font-bold tracking-tight">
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

                    @if ($selectedEvent)
                        {{-- AirPortr Midnight Navy Camera QR Scanner Station --}}
                        <section class="rounded-3xl bg-[#080C54] text-white p-6 shadow-md space-y-4 overflow-hidden relative"
                                 style="background-image: radial-gradient(circle at 85% 15%, rgba(75, 66, 232, 0.5), transparent 55%);"
                                 data-tour="checkin-camera">
                            <div class="flex flex-wrap items-center justify-between gap-4">
                                <div class="flex items-center gap-3.5">
                                    <span class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-white/10 border border-white/15 text-indigo-100">
                                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/></svg>
                                    </span>
                                    <div>
                                        <h2 class="text-base font-bold tracking-tight">Camera QR Scanner</h2>
                                        <p id="camera-status" class="text-xs text-indigo-100/85 mt-0.5">
                                            Point your phone or laptop camera at a QR pass (auto-resets every 2s).
                                        </p>
                                    </div>
                                </div>
                                <button type="button" id="toggle-camera-btn"
                                        class="btn-lift inline-flex items-center gap-2 rounded-full bg-[#4B42E8] px-5 py-2.5 text-xs sm:text-sm font-bold text-white hover:bg-[#3D34D6] shadow-xs cursor-pointer">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/></svg>
                                    <span>Start Camera</span>
                                </button>
                            </div>

                            <div id="camera-select-wrap" class="hidden flex flex-wrap items-center gap-2.5 pt-1">
                                <label for="camera-select" class="text-[11px] font-bold uppercase tracking-wider text-indigo-200/90">
                                    Camera
                                </label>
                                <select id="camera-select"
                                        class="min-w-0 flex-1 max-w-full truncate rounded-full border border-white/25 bg-white/95 px-4 py-2 text-xs font-bold text-[#111330] focus:outline-none focus:ring-2 focus:ring-[#A5A0FF]">
                                </select>
                            </div>

                            <div id="camera-error" class="hidden rounded-2xl border border-rose-400/40 bg-rose-500/20 px-4 py-3 text-xs text-rose-100"></div>

                            <div id="camera-wrapper" class="hidden">
                                <div id="qr-reader" class="w-full max-w-md mx-auto overflow-hidden rounded-2xl border-2 border-white/20 bg-slate-950"></div>
                                <p id="camera-countdown" class="mt-2.5 text-center text-xs font-bold text-emerald-300 hidden"></p>
                            </div>
                        </section>

                        {{-- Manual / USB Scanner Input Pill Card --}}
                        <form id="checkin-form" method="POST" action="{{ route('staff.checkin.scan') }}"
                              class="rounded-3xl border border-[#E4E2F2] bg-white p-6 shadow-xs space-y-3" data-tour="checkin-manual">
                            @csrf
                            <input type="hidden" name="event_id" id="checkin-event-id" value="{{ $selectedEvent->id }}">

                            <div>
                                <label for="ticket_code" class="block pl-2 text-sm font-bold text-[#111330]">
                                    Manual Ticket Code Entry (or USB Scanner)
                                </label>
                                <div class="mt-2.5 flex flex-col sm:flex-row gap-3">
                                    <div class="relative flex-1">
                                        <span class="pointer-events-none absolute inset-y-0 left-4 flex items-center text-[#4B42E8]">
                                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><path d="M14 14h3v3h-3z"/></svg>
                                        </span>
                                        <input id="ticket_code" name="ticket_code" type="text" required autofocus
                                               autocomplete="off"
                                               placeholder="Scan or type ticket code (e.g. CDM-...)"
                                               class="w-full rounded-full border border-[#E4E2F2] bg-[#FAF9FE] pl-11 pr-5 py-3.5 font-mono text-sm uppercase focus:outline-none focus:ring-2 focus:ring-[#4B42E8]">
                                    </div>
                                    <button type="submit" id="checkin-submit"
                                            class="btn-lift inline-flex items-center justify-center gap-2 rounded-full bg-[#4B42E8] px-6 py-3.5 text-sm font-bold text-white shadow-sm hover:bg-[#3D34D6] whitespace-nowrap cursor-pointer">
                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M20 6 9 17l-5-5"/></svg>
                                        <span>Check In</span>
                                    </button>
                                </div>
                                @error('ticket_code')
                                    <p class="mt-1.5 pl-3 text-xs font-medium text-rose-600">{{ $message }}</p>
                                @enderror
                                <p class="mt-2 pl-2 text-xs text-[#64678A]">
                                    Works anytime as a fallback if the camera is unavailable, or with USB/Bluetooth QR scanners.
                                </p>
                            </div>
                        </form>
                    @endif
                </div>

                {{-- Right Column (Status Guide + Live Recent Scans Feed) --}}
                <div class="lg:col-span-5 min-w-0 space-y-5">
                    <section class="rounded-3xl border border-[#E4E2F2] bg-white p-6 shadow-xs space-y-3.5">
                        <h2 class="text-xs font-bold uppercase tracking-wider text-[#64678A]">Door Status Guide</h2>
                        <div class="space-y-2.5 text-xs">
                            <div class="flex items-center gap-3 rounded-2xl bg-emerald-50/80 border border-emerald-200/70 px-3.5 py-2.5">
                                <span class="inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-emerald-600 text-white font-bold">✓</span>
                                <div>
                                    <div class="font-bold text-emerald-950">Checked in (Green)</div>
                                    <div class="text-emerald-800">Valid confirmed ticket — welcome attendee in.</div>
                                </div>
                            </div>
                            <div class="flex items-center gap-3 rounded-2xl bg-amber-50/80 border border-amber-200/70 px-3.5 py-2.5">
                                <span class="inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-amber-500 text-slate-950 font-bold">!</span>
                                <div>
                                    <div class="font-bold text-amber-950">Already checked in (Yellow)</div>
                                    <div class="text-amber-800">Duplicate scan — shows first check-in time.</div>
                                </div>
                            </div>
                            <div class="flex items-center gap-3 rounded-2xl bg-rose-50/80 border border-rose-200/70 px-3.5 py-2.5">
                                <span class="inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-rose-600 text-white font-bold">✕</span>
                                <div>
                                    <div class="font-bold text-rose-950">Blocked (Red)</div>
                                    <div class="text-rose-800">Invalid code, wrong event, Waitlisted, or Cancelled.</div>
                                </div>
                            </div>
                        </div>
                    </section>

                    <section id="recent-scans-box" class="rounded-3xl border border-[#E4E2F2] bg-white p-6 shadow-xs">
                        <div class="flex items-center justify-between mb-3">
                            <h2 class="text-xs font-bold uppercase tracking-wider text-[#64678A]">Recent Scans (Session)</h2>
                            <span class="text-[11px] font-semibold text-[#8C8FAE]">Live feed</span>
                        </div>
                        <p id="recent-scans-empty" class="text-xs text-[#64678A] py-4 text-center rounded-2xl bg-[#FAF9FE] border border-dashed border-[#E4E2F2]">
                            Scans from this door session will appear here instantly.
                        </p>
                        <ul id="recent-scans-list" class="divide-y divide-[#F0EEF9] text-sm"></ul>
                    </section>
                </div>

            </div>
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
    const pctLabel = document.getElementById('checkin-pct-label');
    const progressBar = document.getElementById('checkin-progress-bar');
    const recentEmpty = document.getElementById('recent-scans-empty');
    const recentList = document.getElementById('recent-scans-list');

    const toggleCameraBtn = document.getElementById('toggle-camera-btn');
    const cameraWrapper = document.getElementById('camera-wrapper');
    const cameraStatus = document.getElementById('camera-status');
    const cameraError = document.getElementById('camera-error');
    const cameraCountdown = document.getElementById('camera-countdown');
    const cameraSelectWrap = document.getElementById('camera-select-wrap');
    const cameraSelect = document.getElementById('camera-select');

    const colorStyles = {
        green: {
            banner: 'pop-in rounded-3xl border-2 p-5 shadow-sm transition border-emerald-500 bg-emerald-50 text-emerald-950',
            icon: 'inline-flex h-12 w-12 shrink-0 items-center justify-center rounded-full text-xl font-bold bg-emerald-600 text-white',
            symbol: '✓',
            pill: 'bg-emerald-100 text-emerald-800',
        },
        yellow: {
            banner: 'pop-in rounded-3xl border-2 p-5 shadow-sm transition border-amber-500 bg-amber-50 text-amber-950',
            icon: 'inline-flex h-12 w-12 shrink-0 items-center justify-center rounded-full text-xl font-bold bg-amber-500 text-slate-950',
            symbol: '!',
            pill: 'bg-amber-100 text-amber-900',
        },
        red: {
            banner: 'pop-in rounded-3xl border-2 p-5 shadow-sm transition border-rose-500 bg-rose-50 text-rose-950',
            icon: 'inline-flex h-12 w-12 shrink-0 items-center justify-center rounded-full text-xl font-bold bg-rose-600 text-white',
            symbol: '✕',
            pill: 'bg-rose-100 text-rose-800',
        },
    };

    function playFeedbackTone(color) {
        try {
            const ctx = new (window.AudioContext || window.webkitAudioContext)();
            const osc = ctx.createOscillator();
            const gain = ctx.createGain();
            osc.type = color === 'green' ? 'sine' : 'triangle';
            osc.frequency.value = color === 'green' ? 880 : (color === 'yellow' ? 520 : 240);
            gain.gain.value = 0.08;
            osc.connect(gain);
            gain.connect(ctx.destination);
            osc.start();
            osc.stop(ctx.currentTime + 0.14);
        } catch (_) {}
    }

    function renderResult(data) {
        const style = colorStyles[data.color] || colorStyles.red;
        banner.className = 'hidden';
        void banner.offsetWidth; // trigger smooth pop-in animation on every scan
        banner.className = style.banner;
        iconEl.className = style.icon;
        iconEl.textContent = style.symbol;
        headlineEl.textContent = data.headline;
        detailEl.textContent = data.detail;
        codeEl.textContent = data.ticket_code ? `Code: ${data.ticket_code}` : '';
        playFeedbackTone(data.color);

        if (data.counts && checkedInCountEl && registeredCountEl) {
            checkedInCountEl.textContent = data.counts.checked_in;
            registeredCountEl.textContent = data.counts.registered;
            const pct = data.counts.registered > 0
                ? Math.min(100, Math.round((data.counts.checked_in / data.counts.registered) * 100))
                : 0;
            if (pctLabel) pctLabel.textContent = `${pct}% arrived`;
            if (progressBar) progressBar.style.width = `${pct}%`;
        }

        if (recentList) {
            if (recentEmpty) recentEmpty.classList.add('hidden');
            const li = document.createElement('li');
            li.className = 'pop-in py-2.5 flex items-center justify-between gap-2';
            const left = document.createElement('div');
            left.className = 'min-w-0';
            const nameStrong = document.createElement('div');
            nameStrong.className = 'font-bold text-xs text-[#111330] truncate';
            nameStrong.textContent = data.attendee_name || data.ticket_code || 'Unknown';
            const codeSpan = document.createElement('div');
            codeSpan.className = 'font-mono text-[11px] text-[#64678A] truncate';
            codeSpan.textContent = data.ticket_code || '';
            left.appendChild(nameStrong);
            left.appendChild(codeSpan);

            const pill = document.createElement('span');
            pill.className = `shrink-0 rounded-full px-2.5 py-0.5 text-[11px] font-bold ${style.pill}`;
            pill.textContent = data.headline;

            li.appendChild(left);
            li.appendChild(pill);
            recentList.prepend(li);
            while (recentList.children.length > 8) {
                recentList.removeChild(recentList.lastChild);
            }
        }
    }

    async function submitTicketCode(code) {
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
            return;
        }

        const data = await response.json();
        renderResult(data);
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
            submitBtn.querySelector('span').textContent = 'Checking...';

            try {
                await submitTicketCode(code);
            } catch (_) {
                form.submit();
            } finally {
                submitBtn.disabled = false;
                submitBtn.querySelector('span').textContent = 'Check In';
                codeInput.value = '';
                codeInput.focus();
            }
        });
    }

    let html5QrCode = null;
    let cameraRunning = false;
    let scanPaused = false;

    async function stopCamera() {
        if (html5QrCode && cameraRunning) {
            try {
                await html5QrCode.stop();
                await html5QrCode.clear();
            } catch (_) {}
        }
        cameraRunning = false;
        scanPaused = false;
        if (cameraWrapper) cameraWrapper.classList.add('hidden');
        if (cameraCountdown) cameraCountdown.classList.add('hidden');
        if (toggleCameraBtn) {
            toggleCameraBtn.querySelector('span').textContent = 'Start Camera';
            toggleCameraBtn.className = 'btn-lift inline-flex items-center gap-2 rounded-full bg-[#4B42E8] px-5 py-2.5 text-xs sm:text-sm font-bold text-white hover:bg-[#3D34D6] shadow-xs cursor-pointer';
        }
        if (cameraStatus) cameraStatus.textContent = 'Camera stopped. You can restart it or use manual entry below.';
    }

    function rankCameras(devices) {
        const isVirtualOrIr = (label) => /virtual|obs|droidcam|iriun|phone link|snap|ir camera|infrared|manycam|epoccam/i.test(label || '');
        const isRear = (label) => /back|rear|environment/i.test(label || '');

        return [...devices].sort((a, b) => {
            const score = (d) => {
                if (isVirtualOrIr(d.label)) return 2;
                if (isRear(d.label)) return 0;
                return 1;
            };
            return score(a) - score(b);
        });
    }

    function populateCameraSelect(devices, activeId) {
        if (!cameraSelect || !cameraSelectWrap || devices.length <= 1) {
            if (cameraSelectWrap) cameraSelectWrap.classList.add('hidden');
            return;
        }
        cameraSelect.innerHTML = '';
        devices.forEach((device, idx) => {
            const opt = document.createElement('option');
            opt.value = device.id;
            opt.textContent = device.label || `Camera ${idx + 1}`;
            if (device.id === activeId) opt.selected = true;
            cameraSelect.appendChild(opt);
        });
        cameraSelectWrap.classList.remove('hidden');
    }

    async function startCamera(preferredDeviceId = null) {
        if (!window.Html5Qrcode) {
            cameraError.textContent = 'QR scanner library failed to load. Please use manual code entry below.';
            cameraError.classList.remove('hidden');
            return;
        }

        if (cameraRunning) {
            await stopCamera();
        }

        cameraError.classList.add('hidden');
        cameraWrapper.classList.remove('hidden');
        cameraStatus.textContent = 'Starting camera...';

        const scannerConfig = {
            fps: 10,
            qrbox: (viewfinderWidth, viewfinderHeight) => {
                const edge = Math.floor(Math.min(viewfinderWidth, viewfinderHeight) * 0.72);
                const size = Math.max(150, Math.min(240, edge));
                return { width: size, height: size };
            },
        };

        const onScanSuccess = async (decodedText) => {
            if (scanPaused) return;
            scanPaused = true;
            cameraStatus.textContent = 'QR detected! Checking ticket...';

            try {
                await submitTicketCode(decodedText.trim());
            } catch (_) {
                renderResult({
                    color: 'red',
                    headline: 'Network error',
                    detail: 'Could not reach server. Try again or enter code manually.',
                    ticket_code: decodedText.trim(),
                });
            }

            if (cameraCountdown) {
                cameraCountdown.textContent = 'Ready for next scan in 2 seconds...';
                cameraCountdown.classList.remove('hidden');
            }

            setTimeout(() => {
                if (!cameraRunning) return;
                scanPaused = false;
                if (cameraCountdown) cameraCountdown.classList.add('hidden');
                cameraStatus.textContent = 'Camera active — ready for the next QR code.';
            }, 2000);
        };

        // Rank cameras: rear phone cameras first, real webcams next, virtual/IR cameras last.
        let orderedDevices = [];
        const candidates = [];
        if (preferredDeviceId) {
            candidates.push(preferredDeviceId);
        }

        try {
            const devices = await window.Html5Qrcode.getCameras();
            if (Array.isArray(devices) && devices.length > 0) {
                orderedDevices = rankCameras(devices);
                for (const device of orderedDevices) {
                    if (device.id !== preferredDeviceId) {
                        candidates.push(device.id);
                    }
                }
            }
        } catch (_) {
            // Permission not granted yet or getCameras unsupported; fall back to facingMode constraints.
        }

        if (!preferredDeviceId) {
            candidates.push({ facingMode: 'environment' }, { facingMode: 'user' });
        }

        let lastError = null;
        let startedCandidate = null;

        for (const candidate of candidates) {
            try {
                html5QrCode = new window.Html5Qrcode('qr-reader');
                await html5QrCode.start(candidate, scannerConfig, onScanSuccess, () => {});
                startedCandidate = candidate;
                break;
            } catch (err) {
                lastError = err;
                try {
                    if (html5QrCode) {
                        await html5QrCode.clear();
                    }
                } catch (_) {}
                html5QrCode = null;
            }
        }

        if (startedCandidate !== null) {
            cameraRunning = true;
            if (orderedDevices.length === 0) {
                try {
                    const devices = await window.Html5Qrcode.getCameras();
                    if (Array.isArray(devices) && devices.length > 0) {
                        orderedDevices = rankCameras(devices);
                    }
                } catch (_) {}
            }
            populateCameraSelect(
                orderedDevices,
                typeof startedCandidate === 'string' ? startedCandidate : orderedDevices[0]?.id
            );
            toggleCameraBtn.querySelector('span').textContent = 'Stop Camera';
            toggleCameraBtn.className = 'btn-lift inline-flex items-center gap-2 rounded-full bg-rose-600 px-5 py-2.5 text-xs sm:text-sm font-bold text-white hover:bg-rose-700 shadow-xs cursor-pointer';
            cameraStatus.textContent = 'Camera active — point at a QR ticket to check in.';
            return;
        }

        cameraWrapper.classList.add('hidden');
        if (orderedDevices.length > 1) {
            populateCameraSelect(orderedDevices, preferredDeviceId || orderedDevices[0]?.id);
        }
        const msg = String(lastError?.message || lastError || '');
        if (/NotAllowedError|Permission denied/i.test(msg)) {
            cameraError.textContent = 'Camera permission was denied in your browser. Allow camera access in the address bar, or use manual entry below.';
        } else if (/NotReadableError|TrackStartError|in use|Could not start video/i.test(msg)) {
            cameraError.textContent = 'Camera is busy or unavailable (check if another app is using it or switch camera above / in browser settings). Manual entry is ready below.';
        } else if (/NotFoundError|Requested device not found/i.test(msg)) {
            cameraError.textContent = 'No camera was detected on this device. You can use manual ticket entry or a USB scanner below.';
        } else {
            cameraError.textContent = 'Could not start camera on this device. Check browser camera settings or use manual code entry below.';
        }
        cameraError.classList.remove('hidden');
        cameraStatus.textContent = 'Camera unavailable — manual entry is ready below.';
    }

    if (cameraSelect) {
        cameraSelect.addEventListener('change', () => {
            if (cameraSelect.value) {
                startCamera(cameraSelect.value);
            }
        });
    }

    if (toggleCameraBtn) {
        toggleCameraBtn.addEventListener('click', () => {
            if (cameraRunning) {
                stopCamera();
            } else {
                startCamera(cameraSelect && cameraSelect.value ? cameraSelect.value : null);
            }
        });
    }

    window.addEventListener('beforeunload', () => {
        if (cameraRunning && html5QrCode) {
            html5QrCode.stop().catch(() => {});
        }
    });
</script>
@endpush
