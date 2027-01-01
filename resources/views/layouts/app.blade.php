<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Cebu Event Check-in')</title>
    <link rel="icon" type="image/svg+xml" href="/favicon.svg?v=2">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#F3F2FA] text-[#111330] antialiased flex flex-col overflow-x-hidden selection:bg-[#E6E3FA] selection:text-[#080C54]">
    {{-- Deep Midnight Navy Top Bar (AirPortr-inspired) --}}
    <header class="bg-[#080C54] text-white sticky top-0 z-30 border-b border-white/10">
        <div class="max-w-5xl mx-auto px-4 sm:px-6">
            <div class="flex items-center justify-between gap-3 h-16">
                <a href="{{ route('events.index') }}" class="flex items-center gap-2.5 tracking-tight shrink-0">
                    <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-[#4B42E8] text-white shadow-sm">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="3" y="3" width="7" height="7" rx="1.5"/>
                            <rect x="14" y="3" width="7" height="7" rx="1.5"/>
                            <rect x="3" y="14" width="7" height="7" rx="1.5"/>
                            <path d="M14 14h3v3h-3zM20 14v.01M20 20h.01M14 20h3"/>
                        </svg>
                    </span>
                    <span class="text-base sm:text-lg font-bold tracking-tight">Cebu Events</span>
                </a>

                {{-- Desktop & Landscape Tablet Nav (md: 768px+) --}}
                <nav class="hidden md:flex items-center gap-2.5 text-sm font-semibold">
                    <div class="inline-flex items-center rounded-full bg-white/10 p-1 border border-white/10">
                        <a href="{{ route('events.index') }}"
                           data-tour="nav-events"
                           class="inline-flex items-center h-8 px-4 rounded-full transition {{ request()->routeIs('events.*') ? 'bg-white text-[#080C54] shadow-2xs' : 'text-indigo-100 hover:text-white' }}">
                            Events
                        </a>
                        <a href="{{ route('tickets.lookup.form') }}"
                           data-tour="nav-lookup"
                           class="inline-flex items-center h-8 px-4 rounded-full transition {{ request()->routeIs('tickets.*') ? 'bg-white text-[#080C54] shadow-2xs' : 'text-indigo-100 hover:text-white' }}">
                            Find My Ticket
                        </a>
                    </div>

                    <span class="h-5 w-px bg-white/15"></span>

                    @auth('staff')
                        <a href="{{ route('staff.dashboard') }}"
                           data-tour="nav-staff"
                           class="btn-lift inline-flex items-center gap-1.5 h-9 px-4 rounded-full bg-[#4B42E8] text-white hover:bg-[#3D34D6] transition">
                            <span>Staff Console</span>
                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                        </a>
                    @else
                        <a href="{{ route('staff.login') }}"
                           data-tour="nav-staff"
                           class="btn-lift inline-flex items-center gap-1.5 h-9 px-4 rounded-full transition {{ request()->routeIs('staff.login') ? 'bg-white text-[#080C54]' : 'bg-white/10 border border-white/15 text-white hover:bg-white/20' }}">
                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                            <span>Staff Sign In</span>
                        </a>
                    @endauth

                    <button type="button" data-start-tour
                            class="btn-lift inline-flex items-center gap-1.5 h-9 px-3.5 rounded-full text-indigo-200 hover:text-white hover:bg-white/10 transition cursor-pointer">
                        <span class="inline-flex h-4 w-4 items-center justify-center rounded-full border border-indigo-300/60 text-[10px] font-bold">?</span>
                        <span class="text-xs font-semibold">Tour</span>
                    </button>
                </nav>

                {{-- Animated Mobile / Small-Tablet Toggle (< 768px) --}}
                <button type="button" id="mobile-nav-toggle" aria-label="Toggle navigation menu" aria-expanded="false"
                        class="md:hidden btn-lift inline-flex items-center justify-center h-10 w-10 rounded-full bg-white/10 border border-white/15 text-white hover:bg-white/20 cursor-pointer">
                    <svg id="mobile-icon-open" class="h-5 w-5 transition-transform duration-200" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                        <path d="M4 7h16M4 12h16M4 17h16"/>
                    </svg>
                    <svg id="mobile-icon-close" class="h-5 w-5 hidden transition-transform duration-200" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                        <path d="M18 6 6 18M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            {{-- Smooth Animated Mobile / Small-Tablet Drawer --}}
            <div id="mobile-nav-drawer" class="mobile-drawer md:hidden">
                <nav class="mobile-drawer-inner">
                    <div class="pb-4 pt-2 border-t border-white/10 space-y-1.5 text-sm font-semibold">
                        <a href="{{ route('events.index') }}"
                           data-tour="nav-events"
                           class="flex items-center gap-2.5 px-4 py-2.5 rounded-full transition {{ request()->routeIs('events.*') ? 'bg-white text-[#080C54]' : 'text-indigo-100 hover:bg-white/10' }}">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
                            <span>Events</span>
                        </a>
                        <a href="{{ route('tickets.lookup.form') }}"
                           data-tour="nav-lookup"
                           class="flex items-center gap-2.5 px-4 py-2.5 rounded-full transition {{ request()->routeIs('tickets.*') ? 'bg-white text-[#080C54]' : 'text-indigo-100 hover:bg-white/10' }}">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><path d="M14 14h3v3h-3z"/></svg>
                            <span>Find My Ticket</span>
                        </a>

                        <div class="my-2 border-t border-white/10"></div>

                        @auth('staff')
                            <a href="{{ route('staff.dashboard') }}"
                               data-tour="nav-staff"
                               class="flex items-center justify-between px-4 py-2.5 rounded-full bg-[#4B42E8] text-white">
                                <span>Staff Console</span>
                                <span>→</span>
                            </a>
                        @else
                            <a href="{{ route('staff.login') }}"
                               data-tour="nav-staff"
                               class="flex items-center gap-2.5 px-4 py-2.5 rounded-full transition {{ request()->routeIs('staff.login') ? 'bg-white text-[#080C54]' : 'bg-white/10 text-white hover:bg-white/20' }}">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                                <span>Staff Sign In</span>
                            </a>
                        @endauth

                        <button type="button" data-start-tour
                                class="w-full flex items-center gap-2.5 px-4 py-2.5 rounded-full text-indigo-200 hover:bg-white/10 cursor-pointer">
                            <span class="inline-flex h-4 w-4 items-center justify-center rounded-full border border-indigo-300/60 text-[10px] font-bold">?</span>
                            <span>Take a tour</span>
                        </button>
                    </div>
                </nav>
            </div>
        </div>
    </header>

    {{-- Optional Full-Bleed Midnight Navy Hero Slot --}}
    @yield('hero')

    <main class="page-enter flex-1 max-w-5xl w-full mx-auto px-4 sm:px-6 py-6 sm:py-8">
        @if (session('success'))
            <div class="pop-in mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3.5 text-sm text-emerald-950 flex items-start gap-2.5 shadow-2xs" role="status">
                <span class="inline-flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-emerald-600 text-white text-xs font-bold">✓</span>
                <span class="font-medium">{{ session('success') }}</span>
            </div>
        @endif

        @if ($errors->hasAny(['registration', 'waitlist']))
            <div class="pop-in mb-6 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3.5 text-sm text-rose-950 flex items-start gap-2.5 shadow-2xs" role="alert">
                <span class="inline-flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-rose-600 text-white text-xs font-bold">✕</span>
                <span class="font-medium">{{ $errors->first('registration') ?: $errors->first('waitlist') }}</span>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="mt-auto border-t border-[#E4E2F2] bg-white/80">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 py-4 text-xs text-[#64678A] flex flex-col sm:flex-row items-center justify-between gap-2 text-center sm:text-left">
            <span>All times in Cebu local time (Asia/Manila, UTC+8)</span>
            <span>Free community events · Instant QR Door Check-in</span>
        </div>
    </footer>

    <script>
        const navToggle = document.getElementById('mobile-nav-toggle');
        const navDrawer = document.getElementById('mobile-nav-drawer');
        const iconOpen = document.getElementById('mobile-icon-open');
        const iconClose = document.getElementById('mobile-icon-close');
        if (navToggle && navDrawer) {
            navToggle.addEventListener('click', () => {
                const isOpen = navDrawer.classList.toggle('is-open');
                navToggle.setAttribute('aria-expanded', String(isOpen));
                if (iconOpen && iconClose) {
                    iconOpen.classList.toggle('hidden', isOpen);
                    iconClose.classList.toggle('hidden', !isOpen);
                }
            });
        }
    </script>
    @stack('scripts')
</body>
</html>
