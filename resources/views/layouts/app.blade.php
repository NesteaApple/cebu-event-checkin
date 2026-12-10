<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Cebu Event Check-in')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-900 antialiased flex flex-col selection:bg-indigo-100 selection:text-indigo-900">
    <header class="bg-white/95 backdrop-blur border-b border-slate-200/90 sticky top-0 z-30">
        <div class="max-w-5xl mx-auto px-4 sm:px-6">
            <div class="flex items-center justify-between gap-3 h-16">
                <a href="{{ route('events.index') }}" class="flex items-center gap-2.5 font-bold text-slate-900 tracking-tight shrink-0">
                    <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-indigo-600 text-white shadow-xs">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="3" y="3" width="7" height="7" rx="1"/>
                            <rect x="14" y="3" width="7" height="7" rx="1"/>
                            <rect x="3" y="14" width="7" height="7" rx="1"/>
                            <path d="M14 14h3v3h-3zM20 14v.01M20 20h.01M14 20h3"/>
                        </svg>
                    </span>
                    <span class="text-base sm:text-lg font-extrabold">Cebu Event Check-in</span>
                </a>

                {{-- Desktop Navigation --}}
                <nav class="hidden md:flex items-center gap-1 text-sm font-medium">
                    <a href="{{ route('events.index') }}"
                       class="px-3 py-2 rounded-lg transition {{ request()->routeIs('events.*') ? 'bg-indigo-50 text-indigo-700 font-semibold' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                        Events
                    </a>
                    <a href="{{ route('tickets.lookup.form') }}"
                       class="px-3 py-2 rounded-lg transition {{ request()->routeIs('tickets.*') ? 'bg-indigo-50 text-indigo-700 font-semibold' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                        Find My Ticket
                    </a>

                    @auth('staff')
                        <span class="h-5 w-px bg-slate-200 mx-1.5"></span>
                        <a href="{{ route('staff.dashboard') }}"
                           class="px-3 py-2 rounded-lg transition {{ request()->routeIs('staff.dashboard') ? 'bg-indigo-600 text-white' : 'text-slate-700 hover:bg-slate-100' }}">
                            Dashboard
                        </a>
                        @if (auth('staff')->user()->isOrganizer())
                            <a href="{{ route('staff.events.index') }}"
                               class="px-3 py-2 rounded-lg transition {{ request()->routeIs('staff.events.*') ? 'bg-indigo-600 text-white' : 'text-slate-700 hover:bg-slate-100' }}">
                                Events Admin
                            </a>
                        @endif
                        <a href="{{ route('staff.checkin.index') }}"
                           class="px-3 py-2 rounded-lg transition {{ request()->routeIs('staff.checkin.*') ? 'bg-indigo-600 text-white' : 'text-indigo-700 bg-indigo-50 hover:bg-indigo-100 font-semibold' }}">
                            Check-in
                        </a>
                        <a href="{{ route('staff.attendees.default') }}"
                           class="px-3 py-2 rounded-lg transition {{ request()->routeIs('staff.attendees.*') ? 'bg-indigo-600 text-white' : 'text-slate-700 hover:bg-slate-100' }}">
                            Attendees
                        </a>
                        @if (auth('staff')->user()->isOrganizer())
                            <a href="{{ route('staff.users.index') }}"
                               class="px-3 py-2 rounded-lg transition {{ request()->routeIs('staff.users.*') ? 'bg-indigo-600 text-white' : 'text-slate-700 hover:bg-slate-100' }}">
                                Staff
                            </a>
                            <a href="{{ route('staff.audit-logs.index') }}"
                               class="px-3 py-2 rounded-lg transition {{ request()->routeIs('staff.audit-logs.*') ? 'bg-indigo-600 text-white' : 'text-slate-700 hover:bg-slate-100' }}">
                                Audit
                            </a>
                        @endif
                        <form method="POST" action="{{ route('staff.logout') }}" class="inline ml-1">
                            @csrf
                            <button type="submit"
                                    class="px-3 py-2 rounded-lg text-slate-500 hover:bg-rose-50 hover:text-rose-700 transition cursor-pointer">
                                Sign Out
                            </button>
                        </form>
                    @else
                        <a href="{{ route('staff.login') }}"
                           class="ml-1 px-3.5 py-2 rounded-xl border border-slate-200 text-slate-700 font-semibold hover:bg-slate-100 transition">
                            Staff Sign In
                        </a>
                    @endauth
                </nav>

                {{-- Mobile Menu Toggle --}}
                <button type="button" id="mobile-nav-toggle" aria-label="Toggle navigation menu" aria-expanded="false"
                        class="md:hidden inline-flex items-center justify-center rounded-xl border border-slate-200 p-2 text-slate-700 hover:bg-slate-100 cursor-pointer">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                        <path d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>

            {{-- Mobile Dropdown Nav --}}
            <nav id="mobile-nav-menu" class="hidden md:hidden pb-4 pt-2 border-t border-slate-100 space-y-1 text-sm font-medium">
                <a href="{{ route('events.index') }}"
                   class="block px-3 py-2.5 rounded-xl {{ request()->routeIs('events.*') ? 'bg-indigo-50 text-indigo-700 font-semibold' : 'text-slate-700 hover:bg-slate-100' }}">
                    Events
                </a>
                <a href="{{ route('tickets.lookup.form') }}"
                   class="block px-3 py-2.5 rounded-xl {{ request()->routeIs('tickets.*') ? 'bg-indigo-50 text-indigo-700 font-semibold' : 'text-slate-700 hover:bg-slate-100' }}">
                    Find My Ticket
                </a>

                @auth('staff')
                    <div class="my-2 border-t border-slate-100"></div>
                    <a href="{{ route('staff.dashboard') }}"
                       class="block px-3 py-2.5 rounded-xl {{ request()->routeIs('staff.dashboard') ? 'bg-indigo-600 text-white' : 'text-slate-700 hover:bg-slate-100' }}">
                        Dashboard
                    </a>
                    @if (auth('staff')->user()->isOrganizer())
                        <a href="{{ route('staff.events.index') }}"
                           class="block px-3 py-2.5 rounded-xl {{ request()->routeIs('staff.events.*') ? 'bg-indigo-600 text-white' : 'text-slate-700 hover:bg-slate-100' }}">
                            Manage Events
                        </a>
                    @endif
                    <a href="{{ route('staff.checkin.index') }}"
                       class="block px-3 py-2.5 rounded-xl {{ request()->routeIs('staff.checkin.*') ? 'bg-indigo-600 text-white' : 'bg-indigo-50 text-indigo-700 font-semibold' }}">
                        Door Check-in
                    </a>
                    <a href="{{ route('staff.attendees.default') }}"
                       class="block px-3 py-2.5 rounded-xl {{ request()->routeIs('staff.attendees.*') ? 'bg-indigo-600 text-white' : 'text-slate-700 hover:bg-slate-100' }}">
                        Attendees
                    </a>
                    @if (auth('staff')->user()->isOrganizer())
                        <a href="{{ route('staff.users.index') }}"
                           class="block px-3 py-2.5 rounded-xl {{ request()->routeIs('staff.users.*') ? 'bg-indigo-600 text-white' : 'text-slate-700 hover:bg-slate-100' }}">
                            Staff Accounts
                        </a>
                        <a href="{{ route('staff.audit-logs.index') }}"
                           class="block px-3 py-2.5 rounded-xl {{ request()->routeIs('staff.audit-logs.*') ? 'bg-indigo-600 text-white' : 'text-slate-700 hover:bg-slate-100' }}">
                            Audit Log
                        </a>
                    @endif
                    <form method="POST" action="{{ route('staff.logout') }}" class="pt-1">
                        @csrf
                        <button type="submit"
                                class="w-full text-left px-3 py-2.5 rounded-xl text-rose-700 hover:bg-rose-50 font-semibold cursor-pointer">
                            Sign Out
                        </button>
                    </form>
                @else
                    <a href="{{ route('staff.login') }}"
                       class="block px-3 py-2.5 rounded-xl text-indigo-700 bg-indigo-50 font-semibold">
                        Staff Sign In
                    </a>
                @endauth
            </nav>
        </div>
    </header>

    @auth('staff')
        <div class="bg-slate-900 text-slate-200 text-xs">
            <div class="max-w-5xl mx-auto px-4 sm:px-6 py-1.5 flex items-center justify-between gap-2">
                <span class="truncate">Signed in as <strong class="text-white">{{ auth('staff')->user()->name }}</strong></span>
                <span class="shrink-0 uppercase tracking-wider px-2 py-0.5 rounded-md bg-slate-800 text-indigo-300 font-semibold">
                    {{ str_replace('_', ' ', auth('staff')->user()->role) }}
                </span>
            </div>
        </div>
    @endauth

    <main class="flex-1 max-w-5xl w-full mx-auto px-4 sm:px-6 py-6 sm:py-9">
        @if (session('success'))
            <div class="mb-6 rounded-2xl border border-emerald-300 bg-emerald-50 px-4 py-3.5 text-sm text-emerald-900 flex items-start gap-2.5 shadow-2xs" role="status">
                <span class="inline-flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-emerald-600 text-white text-xs font-bold">✓</span>
                <span class="font-medium">{{ session('success') }}</span>
            </div>
        @endif

        @if ($errors->hasAny(['registration', 'waitlist']))
            <div class="mb-6 rounded-2xl border border-rose-300 bg-rose-50 px-4 py-3.5 text-sm text-rose-900 flex items-start gap-2.5 shadow-2xs" role="alert">
                <span class="inline-flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-rose-600 text-white text-xs font-bold">✕</span>
                <span class="font-medium">{{ $errors->first('registration') ?: $errors->first('waitlist') }}</span>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="border-t border-slate-200 bg-white mt-auto">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 py-4 text-xs text-slate-500 flex flex-col sm:flex-row items-center justify-between gap-2">
            <span>All times in Cebu local time (Asia/Manila, UTC+8)</span>
            <span>Free community events · Instant QR Check-in</span>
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
