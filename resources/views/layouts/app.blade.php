<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Cebu Event Check-in')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-900 antialiased flex flex-col">
    <header class="bg-white border-b border-slate-200 sticky top-0 z-30">
        <div class="max-w-5xl mx-auto px-4 sm:px-6">
            <div class="flex flex-wrap items-center justify-between gap-3 py-3">
                <a href="{{ route('events.index') }}" class="flex items-center gap-2.5 font-bold text-slate-900 tracking-tight">
                    <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-indigo-600 text-white text-sm font-extrabold shadow-xs">
                        QR
                    </span>
                    <span class="text-base sm:text-lg">Cebu Event Check-in</span>
                </a>

                <nav class="flex flex-wrap items-center gap-1.5 sm:gap-2 text-sm font-medium">
                    <a href="{{ route('events.index') }}"
                       class="px-3 py-2 rounded-lg transition {{ request()->routeIs('events.*') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                        Events
                    </a>
                    <a href="{{ route('tickets.lookup.form') }}"
                       class="px-3 py-2 rounded-lg transition {{ request()->routeIs('tickets.*') ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                        Find My Ticket
                    </a>

                    @auth('staff')
                        <span class="hidden sm:inline-block h-5 w-px bg-slate-200 mx-1"></span>
                        <a href="{{ route('staff.dashboard') }}"
                           class="px-3 py-2 rounded-lg transition {{ request()->routeIs('staff.dashboard') ? 'bg-indigo-600 text-white' : 'text-slate-700 hover:bg-slate-100' }}">
                            Dashboard
                        </a>
                        @if (auth('staff')->user()->isOrganizer())
                            <a href="{{ route('staff.events.index') }}"
                               class="px-3 py-2 rounded-lg transition {{ request()->routeIs('staff.events.*') ? 'bg-indigo-600 text-white' : 'text-slate-700 hover:bg-slate-100' }}">
                                Manage Events
                            </a>
                        @endif
                        <a href="{{ route('staff.checkin.index') }}"
                           class="px-3 py-2 rounded-lg transition {{ request()->routeIs('staff.checkin.*') ? 'bg-indigo-600 text-white' : 'text-indigo-700 bg-indigo-50 hover:bg-indigo-100' }}">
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
                                Audit Log
                            </a>
                        @endif
                        <form method="POST" action="{{ route('staff.logout') }}" class="inline">
                            @csrf
                            <button type="submit"
                                    class="px-3 py-2 rounded-lg text-slate-600 hover:bg-rose-50 hover:text-rose-700 transition cursor-pointer">
                                Sign Out
                            </button>
                        </form>
                    @else
                        <a href="{{ route('staff.login') }}"
                           class="px-3 py-2 rounded-lg border border-slate-200 text-slate-700 hover:bg-slate-100 transition">
                            Staff Sign In
                        </a>
                    @endauth
                </nav>
            </div>
        </div>
    </header>

    @auth('staff')
        <div class="bg-slate-900 text-slate-200 text-xs">
            <div class="max-w-5xl mx-auto px-4 sm:px-6 py-1.5 flex items-center justify-between">
                <span>Signed in as <strong class="text-white">{{ auth('staff')->user()->name }}</strong></span>
                <span class="uppercase tracking-wider px-2 py-0.5 rounded bg-slate-800 text-indigo-300 font-semibold">
                    {{ str_replace('_', ' ', auth('staff')->user()->role) }}
                </span>
            </div>
        </div>
    @endauth

    <main class="flex-1 max-w-5xl w-full mx-auto px-4 sm:px-6 py-6 sm:py-8">
        @if (session('success'))
            <div class="mb-6 rounded-xl border border-emerald-300 bg-emerald-50 px-4 py-3 text-sm text-emerald-900 flex items-start gap-2.5" role="status">
                <span class="font-bold text-emerald-700">✓</span>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if ($errors->hasAny(['registration', 'waitlist']))
            <div class="mb-6 rounded-xl border border-rose-300 bg-rose-50 px-4 py-3 text-sm text-rose-900 flex items-start gap-2.5" role="alert">
                <span class="font-bold text-rose-700">✕</span>
                <span>{{ $errors->first('registration') ?: $errors->first('waitlist') }}</span>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="border-t border-slate-200 bg-white mt-auto">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 py-4 text-xs text-slate-500 flex flex-col sm:flex-row items-center justify-between gap-2">
            <span>All event times shown in Cebu local time (Asia/Manila, UTC+8)</span>
            <span>Free community events · QR Door Check-in</span>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
