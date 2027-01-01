<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Staff Console · Cebu Events')</title>
    <link rel="icon" type="image/svg+xml" href="/favicon.svg?v=2">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#F3F2FA] text-[#111330] antialiased flex flex-col lg:flex-row overflow-x-hidden selection:bg-[#E6E3FA] selection:text-[#080C54]">
    @php
        $staffUser = auth('staff')->user();
        $displayName = trim(preg_replace('/\s*\([^)]*\)\s*/', '', $staffUser->name));
        $nameParts = preg_split('/\s+/', $displayName);
        $initials = strtoupper(substr($nameParts[0] ?? 'S', 0, 1) . substr($nameParts[1] ?? '', 0, 1));
    @endphp

    {{-- Brevo-style Fixed Left Sidebar (lg: 1024px+ Desktop) + Sticky Top Header & Smooth Drawer (Mobile & Tablet) --}}
    <aside class="sticky top-0 bg-white/95 backdrop-blur border-b lg:border-b-0 lg:border-r border-[#E4E2F2] lg:w-64 lg:min-h-screen lg:h-screen flex flex-col justify-between shrink-0 z-30">
        <div class="flex flex-col lg:flex-1 lg:min-h-0">
            {{-- Brand + Mobile/Tablet Toggle --}}
            <div class="px-4 sm:px-5 h-16 flex items-center justify-between border-b border-[#F0EEF9] shrink-0">
                <a href="{{ route('staff.dashboard') }}" class="flex items-center gap-2.5 tracking-tight group">
                    <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-[#080C54] text-white shadow-xs group-hover:bg-[#4B42E8] transition">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="3" y="3" width="7" height="7" rx="1.5"/>
                            <rect x="14" y="3" width="7" height="7" rx="1.5"/>
                            <rect x="3" y="14" width="7" height="7" rx="1.5"/>
                            <path d="M14 14h3v3h-3zM20 20h.01"/>
                        </svg>
                    </span>
                    <div>
                        <div class="text-sm font-bold text-[#111330] leading-tight">Cebu Events</div>
                        <div class="text-[11px] font-medium text-[#64678A]">Staff Console</div>
                    </div>
                </a>

                <div class="flex items-center gap-2 lg:hidden">
                    <a href="{{ route('staff.checkin.index') }}"
                       class="btn-lift inline-flex items-center gap-1.5 rounded-full bg-[#E6E3FA] px-3.5 py-1.5 text-xs font-bold text-[#080C54]">
                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M3 7V5a2 2 0 0 1 2-2h2M17 3h2a2 2 0 0 1 2 2v2M21 17v2a2 2 0 0 1-2 2h-2M7 21H5a2 2 0 0 1-2-2v-2"/><path d="M9 12l2 2 4-4"/></svg>
                        <span>Check-in</span>
                    </a>
                    <button type="button" id="staff-mobile-toggle" aria-label="Toggle staff menu" aria-expanded="false"
                            class="btn-lift inline-flex items-center justify-center h-10 w-10 rounded-full border border-[#E4E2F2] text-[#111330] hover:bg-[#F3F2FA] cursor-pointer">
                        <svg id="staff-icon-open" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                            <path d="M4 7h16M4 12h16M4 17h16"/>
                        </svg>
                        <svg id="staff-icon-close" class="h-5 w-5 hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                            <path d="M18 6 6 18M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>

            {{-- Desktop Permanent Sidebar Nav (lg: 1024px+) --}}
            <nav class="hidden lg:flex lg:flex-col flex-1 overflow-y-auto p-3.5 space-y-1 text-sm font-semibold">
                <a href="{{ route('staff.dashboard') }}"
                   data-tour="sidebar-dashboard"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('staff.dashboard') ? 'bg-[#E6E3FA] text-[#080C54]' : 'text-[#4B4E6D] hover:bg-[#F3F2FA] hover:text-[#111330]' }}">
                    <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="9" rx="1.5"/><rect x="14" y="3" width="7" height="5" rx="1.5"/><rect x="14" y="12" width="7" height="9" rx="1.5"/><rect x="3" y="16" width="7" height="5" rx="1.5"/></svg>
                    <span>Dashboard</span>
                </a>

                <a href="{{ route('staff.checkin.index') }}"
                   data-tour="sidebar-checkin"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('staff.checkin.*') ? 'bg-[#E6E3FA] text-[#080C54]' : 'text-[#4B4E6D] hover:bg-[#F3F2FA] hover:text-[#111330]' }}">
                    <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 7V5a2 2 0 0 1 2-2h2M17 3h2a2 2 0 0 1 2 2v2M21 17v2a2 2 0 0 1-2 2h-2M7 21H5a2 2 0 0 1-2-2v-2"/><path d="M9 12l2 2 4-4"/></svg>
                    <span>Door Check-in</span>
                </a>

                <a href="{{ route('staff.attendees.default') }}"
                   data-tour="sidebar-attendees"
                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('staff.attendees.*') ? 'bg-[#E6E3FA] text-[#080C54]' : 'text-[#4B4E6D] hover:bg-[#F3F2FA] hover:text-[#111330]' }}">
                    <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    <span>Attendees</span>
                </a>

                @if ($staffUser->isOrganizer())
                    <div class="pt-4 pb-1 px-3.5 text-[11px] font-bold uppercase tracking-wider text-[#8C8FAE]">Organizer</div>

                    <a href="{{ route('staff.events.index') }}"
                       data-tour="sidebar-events"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('staff.events.*') ? 'bg-[#E6E3FA] text-[#080C54]' : 'text-[#4B4E6D] hover:bg-[#F3F2FA] hover:text-[#111330]' }}">
                        <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
                        <span>Manage Events</span>
                    </a>

                    <a href="{{ route('staff.users.index') }}"
                       data-tour="sidebar-staff"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('staff.users.*') ? 'bg-[#E6E3FA] text-[#080C54]' : 'text-[#4B4E6D] hover:bg-[#F3F2FA] hover:text-[#111330]' }}">
                        <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                        <span>Staff Accounts</span>
                    </a>

                    <a href="{{ route('staff.audit-logs.index') }}"
                       data-tour="sidebar-audit"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('staff.audit-logs.*') ? 'bg-[#E6E3FA] text-[#080C54]' : 'text-[#4B4E6D] hover:bg-[#F3F2FA] hover:text-[#111330]' }}">
                        <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M16 13H8M16 17H8M10 9H8"/></svg>
                        <span>Audit Log</span>
                    </a>
                @endif

                <div class="pt-4 mt-auto border-t border-[#F0EEF9] space-y-1">
                    <button type="button" data-start-tour
                            class="w-full text-left flex items-center gap-2.5 px-3.5 py-2 rounded-xl text-xs font-semibold text-[#4B42E8] hover:bg-[#F3F2FA] transition cursor-pointer">
                        <span class="inline-flex h-4 w-4 items-center justify-center rounded-full bg-[#E6E3FA] text-[10px] font-bold">?</span>
                        <span>Take a Product Tour</span>
                    </button>
                    <a href="{{ route('events.index') }}"
                       class="flex items-center gap-2.5 px-3.5 py-2 rounded-xl text-xs font-medium text-[#64678A] hover:bg-[#F3F2FA] hover:text-[#111330] transition">
                        <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                        <span>View public site</span>
                    </a>
                </div>
            </nav>

            {{-- Smooth Animated Mobile & Tablet Drawer (< 1024px) --}}
            <div id="staff-mobile-drawer" class="mobile-drawer lg:hidden">
                <nav class="mobile-drawer-inner">
                    <div class="p-4 space-y-1 text-sm font-semibold bg-white max-h-[calc(100vh-4rem)] overflow-y-auto shadow-lg">
                        <div class="grid gap-1 sm:grid-cols-2">
                            <a href="{{ route('staff.dashboard') }}"
                               data-tour="sidebar-dashboard"
                               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('staff.dashboard') ? 'bg-[#E6E3FA] text-[#080C54]' : 'text-[#4B4E6D] hover:bg-[#F3F2FA]' }}">
                                <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="9" rx="1.5"/><rect x="14" y="3" width="7" height="5" rx="1.5"/><rect x="14" y="12" width="7" height="9" rx="1.5"/><rect x="3" y="16" width="7" height="5" rx="1.5"/></svg>
                                <span>Dashboard</span>
                            </a>
                            <a href="{{ route('staff.checkin.index') }}"
                               data-tour="sidebar-checkin"
                               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('staff.checkin.*') ? 'bg-[#E6E3FA] text-[#080C54]' : 'text-[#4B4E6D] hover:bg-[#F3F2FA]' }}">
                                <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 7V5a2 2 0 0 1 2-2h2M17 3h2a2 2 0 0 1 2 2v2M21 17v2a2 2 0 0 1-2 2h-2M7 21H5a2 2 0 0 1-2-2v-2"/><path d="M9 12l2 2 4-4"/></svg>
                                <span>Door Check-in</span>
                            </a>
                            <a href="{{ route('staff.attendees.default') }}"
                               data-tour="sidebar-attendees"
                               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('staff.attendees.*') ? 'bg-[#E6E3FA] text-[#080C54]' : 'text-[#4B4E6D] hover:bg-[#F3F2FA]' }}">
                                <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                                <span>Attendees</span>
                            </a>

                            @if ($staffUser->isOrganizer())
                                <a href="{{ route('staff.events.index') }}"
                                   data-tour="sidebar-events"
                                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('staff.events.*') ? 'bg-[#E6E3FA] text-[#080C54]' : 'text-[#4B4E6D] hover:bg-[#F3F2FA]' }}">
                                    <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
                                    <span>Manage Events</span>
                                </a>
                                <a href="{{ route('staff.users.index') }}"
                                   data-tour="sidebar-staff"
                                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('staff.users.*') ? 'bg-[#E6E3FA] text-[#080C54]' : 'text-[#4B4E6D] hover:bg-[#F3F2FA]' }}">
                                    <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                                    <span>Staff Accounts</span>
                                </a>
                                <a href="{{ route('staff.audit-logs.index') }}"
                                   data-tour="sidebar-audit"
                                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition {{ request()->routeIs('staff.audit-logs.*') ? 'bg-[#E6E3FA] text-[#080C54]' : 'text-[#4B4E6D] hover:bg-[#F3F2FA]' }}">
                                    <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M16 13H8M16 17H8"/></svg>
                                    <span>Audit Log</span>
                                </a>
                            @endif
                        </div>

                        <div class="pt-3 mt-3 border-t border-[#F0EEF9] flex flex-wrap items-center justify-between gap-2">
                            <button type="button" data-start-tour
                                    class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-xs font-semibold text-[#4B42E8] hover:bg-[#F3F2FA] cursor-pointer">
                                <span class="inline-flex h-4 w-4 items-center justify-center rounded-full bg-[#E6E3FA] text-[10px] font-bold">?</span>
                                <span>Take a Product Tour</span>
                            </button>
                            <a href="{{ route('events.index') }}"
                               class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-medium text-[#64678A] hover:bg-[#F3F2FA]">
                                <span>View public site ↗</span>
                            </a>
                        </div>

                        {{-- Consistent Centered Mobile/Tablet Profile Card --}}
                        <div class="mt-3 pt-4 border-t border-[#F0EEF9] flex flex-col items-center text-center bg-[#FAF9FE] rounded-2xl p-4">
                            <span class="inline-flex h-11 w-11 items-center justify-center rounded-full bg-[#080C54] text-white text-xs font-bold ring-4 ring-[#E6E3FA]">
                                {{ $initials }}
                            </span>
                            <div class="mt-2 text-sm font-bold text-[#111330]">{{ $displayName }}</div>
                            <span class="mt-1 inline-flex items-center gap-1.5 rounded-full bg-[#E6E3FA] px-3 py-0.5 text-[10px] font-bold uppercase tracking-wider text-[#1E1B5E]">
                                <span class="h-1.5 w-1.5 rounded-full bg-[#4B42E8]"></span>
                                {{ str_replace('_', ' ', $staffUser->role) }}
                            </span>
                            <form method="POST" action="{{ route('staff.logout') }}" class="mt-3 w-full max-w-[200px]">
                                @csrf
                                <button type="submit"
                                        class="btn-lift w-full inline-flex items-center justify-center gap-2 rounded-full border border-[#E4E2F2] bg-white px-4 py-2 text-xs font-bold text-[#4B4E6D] hover:text-rose-700 hover:border-rose-200 hover:bg-rose-50 cursor-pointer">
                                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                                    <span>Sign out</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </nav>
            </div>
        </div>

        {{-- Centered Bottom-Left Profile Card (Desktop lg+) --}}
        <div class="hidden lg:flex flex-col items-center text-center p-5 border-t border-[#F0EEF9] bg-[#FAF9FE]">
            <span class="inline-flex h-12 w-12 items-center justify-center rounded-full bg-[#080C54] text-white text-sm font-bold shadow-xs ring-4 ring-[#E6E3FA]">
                {{ $initials }}
            </span>

            <div class="mt-2.5 text-sm font-bold text-[#111330] max-w-full truncate" title="{{ $staffUser->name }}">
                {{ $displayName }}
            </div>

            <span class="mt-1 inline-flex items-center gap-1.5 rounded-full bg-[#E6E3FA] px-3 py-0.5 text-[10px] font-bold uppercase tracking-wider text-[#1E1B5E]">
                <span class="h-1.5 w-1.5 rounded-full bg-[#4B42E8]"></span>
                {{ str_replace('_', ' ', $staffUser->role) }}
            </span>

            <form method="POST" action="{{ route('staff.logout') }}" class="mt-3.5 w-full">
                @csrf
                <button type="submit"
                        class="btn-lift w-full inline-flex items-center justify-center gap-2 rounded-full border border-[#E4E2F2] bg-white px-4 py-2 text-xs font-bold text-[#4B4E6D] hover:text-rose-700 hover:border-rose-200 hover:bg-rose-50 whitespace-nowrap cursor-pointer">
                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                    <span>Sign out</span>
                </button>
            </form>
        </div>
    </aside>

    {{-- Main Staff Workspace --}}
    <div class="flex-1 min-w-0 flex flex-col">
        <main class="page-enter flex-1 max-w-6xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8 lg:py-9">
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
    </div>

    <script>
        const staffToggle = document.getElementById('staff-mobile-toggle');
        const staffDrawer = document.getElementById('staff-mobile-drawer');
        const staffIconOpen = document.getElementById('staff-icon-open');
        const staffIconClose = document.getElementById('staff-icon-close');
        if (staffToggle && staffDrawer) {
            staffToggle.addEventListener('click', () => {
                const isOpen = staffDrawer.classList.toggle('is-open');
                staffToggle.setAttribute('aria-expanded', String(isOpen));
                if (staffIconOpen && staffIconClose) {
                    staffIconOpen.classList.toggle('hidden', isOpen);
                    staffIconClose.classList.toggle('hidden', !isOpen);
                }
            });
        }
    </script>
    @stack('scripts')
</body>
</html>
