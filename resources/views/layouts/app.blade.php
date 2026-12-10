<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Cebu Event Check-in')</title>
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
                    <span class="text-base sm:text-lg font-extrabold tracking-tight">Cebu Events</span>
                </a>

                {{-- Desktop Public Nav --}}
                <nav class="hidden sm:flex items-center gap-2 text-sm font-semibold">
                    <a href="{{ route('events.index') }}"
                       data-tour="nav-events"
                       class="px-4 py-2 rounded-full transition {{ request()->routeIs('events.*') ? 'bg-white text-[#080C54]' : 'text-indigo-100 hover:bg-white/10 hover:text-white' }}">
                        Events
                    </a>
                    <a href="{{ route('tickets.lookup.form') }}"
                       data-tour="nav-lookup"
                       class="px-4 py-2 rounded-full transition {{ request()->routeIs('tickets.*') ? 'bg-white text-[#080C54]' : 'text-indigo-100 hover:bg-white/10 hover:text-white' }}">
                        Find My Ticket
                    </a>

                    @auth('staff')
                        <a href="{{ route('staff.dashboard') }}"
                           data-tour="nav-staff"
                           class="ml-1 px-4 py-2 rounded-full bg-[#4B42E8] text-white hover:bg-[#3D34D6] transition">
                            Staff Console →
                        </a>
                    @else
                        <a href="{{ route('staff.login') }}"
                           data-tour="nav-staff"
                           class="ml-1 px-4 py-2 rounded-full transition {{ request()->routeIs('staff.login') ? 'bg-white text-[#080C54]' : 'bg-white/10 border border-white/20 text-white hover:bg-white/20' }}">
                            Staff Sign In
                        </a>
                    @endauth

                    <button type="button" data-start-tour
                            class="ml-1 inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full border border-white/15 bg-white/5 text-xs font-semibold text-indigo-100 hover:text-white hover:bg-white/15 transition cursor-pointer">
                        <span class="inline-flex h-4 w-4 items-center justify-center rounded-full bg-white/20 text-[10px] font-bold">?</span>
                        <span>Tour</span>
                    </button>
                </nav>

                {{-- Mobile Menu Toggle --}}
                <button type="button" id="mobile-nav-toggle" aria-label="Toggle menu" aria-expanded="false"
                        class="sm:hidden inline-flex items-center justify-center rounded-full bg-white/10 border border-white/15 p-2 text-white hover:bg-white/20 cursor-pointer">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                        <path d="M4 7h16M4 12h16M4 17h16"/>
                    </svg>
                </button>
            </div>

            {{-- Mobile Nav Drawer --}}
            <nav id="mobile-nav-menu" class="hidden sm:hidden pb-4 pt-2 border-t border-white/10 space-y-1.5 text-sm font-semibold">
                <a href="{{ route('events.index') }}"
                   class="block px-4 py-2.5 rounded-full {{ request()->routeIs('events.*') ? 'bg-white text-[#080C54]' : 'text-indigo-100 hover:bg-white/10' }}">
                    Events
                </a>
                <a href="{{ route('tickets.lookup.form') }}"
                   class="block px-4 py-2.5 rounded-full {{ request()->routeIs('tickets.*') ? 'bg-white text-[#080C54]' : 'text-indigo-100 hover:bg-white/10' }}">
                    Find My Ticket
                </a>
                @auth('staff')
                    <a href="{{ route('staff.dashboard') }}"
                       class="block px-4 py-2.5 rounded-full bg-[#4B42E8] text-white">
                        Staff Console →
                    </a>
                @else
                    <a href="{{ route('staff.login') }}"
                       class="block px-4 py-2.5 rounded-full bg-white/10 text-white">
                        Staff Sign In
                    </a>
                @endauth
                <button type="button" data-start-tour
                        class="w-full text-left px-4 py-2.5 rounded-full text-indigo-200 hover:bg-white/10 cursor-pointer">
                    Take a tour
                </button>
            </nav>
        </div>
    </header>

    {{-- Optional Full-Bleed Midnight Navy Hero Slot --}}
    @yield('hero')

    <main class="page-enter flex-1 max-w-5xl w-full mx-auto px-4 sm:px-6 py-6 sm:py-8">
        @if (session('success'))
            <div class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3.5 text-sm text-emerald-950 flex items-start gap-2.5 shadow-2xs" role="status">
                <span class="inline-flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-emerald-600 text-white text-xs font-bold">✓</span>
                <span class="font-medium">{{ session('success') }}</span>
            </div>
        @endif

        @if ($errors->hasAny(['registration', 'waitlist']))
            <div class="mb-6 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3.5 text-sm text-rose-950 flex items-start gap-2.5 shadow-2xs" role="alert">
                <span class="inline-flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-rose-600 text-white text-xs font-bold">✕</span>
                <span class="font-medium">{{ $errors->first('registration') ?: $errors->first('waitlist') }}</span>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="mt-auto border-t border-[#E4E2F2] bg-white/80">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 py-4 text-xs text-[#64678A] flex flex-col sm:flex-row items-center justify-between gap-2">
            <span>All times in Cebu local time (Asia/Manila, UTC+8)</span>
            <span>Free community events · Instant QR Door Check-in</span>
        </div>
    </footer>

    <script>
        const navToggle = document.getElementById('mobile-nav-toggle');
        const navMenu = document.getElementById('mobile-nav-menu');
        if (navToggle && navMenu) {
            navToggle.addEventListener('click', () => {
                const isHidden = navMenu.classList.toggle('hidden');
                navToggle.setAttribute('aria-expanded', String(!isHidden));
            });
        }
    </script>
    @stack('scripts')
</body>
</html>
