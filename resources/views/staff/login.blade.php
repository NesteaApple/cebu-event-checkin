@extends('layouts.app')

@section('title', 'Staff Sign In · Cebu Events')

@section('content')
    <div class="max-w-md mx-auto my-6">
        <div class="rounded-[28px] bg-white shadow-xl shadow-indigo-950/10 ring-1 ring-[#E4E2F2] overflow-hidden">
            <div class="bg-[#080C54] px-7 pt-7 pb-12 text-white"
                 style="background-image: radial-gradient(circle at 85% 15%, rgba(75, 66, 232, 0.5), transparent 60%);">
                <span class="inline-flex items-center rounded-full bg-white/15 px-3 py-1 text-[11px] font-semibold text-[#E6E3FA]">
                    Staff Portal
                </span>
                <h1 class="mt-3 text-2xl font-bold tracking-tight">Staff Sign In</h1>
                <p class="mt-1.5 text-sm text-indigo-100/90">
                    Sign in to access door QR check-in, attendee lists, and event management.
                </p>
            </div>

            <div class="-mt-6 bg-white rounded-t-[28px] px-7 py-7 relative" data-tour="staff-login-card">
                <form method="POST" action="{{ route('staff.login.submit') }}" class="space-y-4" novalidate>
                    @csrf

                    <div>
                        <label for="username" class="block pl-3 text-xs font-bold text-[#111330] mb-1">Username</label>
                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-4 flex items-center text-[#4B42E8]">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                            </span>
                            <input id="username" name="username" type="text" required autofocus
                                   value="{{ old('username') }}" autocomplete="username"
                                   placeholder="organizer or doorstaff"
                                   class="block w-full rounded-full border pl-11 pr-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#4B42E8] {{ $errors->has('username') ? 'border-rose-400 bg-rose-50/40' : 'border-[#E4E2F2] bg-white' }}">
                        </div>
                        @error('username')
                            <p class="mt-1.5 pl-3 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="block pl-3 text-xs font-bold text-[#111330] mb-1">Password</label>
                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-4 flex items-center text-[#4B42E8]">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                            </span>
                            <input id="password" name="password" type="password" required autocomplete="current-password"
                                   placeholder="Enter your password"
                                   class="block w-full rounded-full border pl-11 pr-12 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#4B42E8] {{ $errors->has('password') ? 'border-rose-400 bg-rose-50/40' : 'border-[#E4E2F2] bg-white' }}">
                            <button type="button" data-password-toggle="password" aria-label="Show password" aria-pressed="false"
                                    class="absolute inset-y-0 right-2 flex items-center justify-center rounded-full px-2.5 text-[#64678A] hover:text-[#4B42E8] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#4B42E8] transition cursor-pointer">
                                <svg data-eye-open class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/>
                                    <circle cx="12" cy="12" r="3"/>
                                </svg>
                                <svg data-eye-closed class="hidden h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"/>
                                    <path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c6.5 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"/>
                                    <path d="M6.61 6.61A13.53 13.53 0 0 0 2 12s3.5 7 10 7a9.74 9.74 0 0 0 5.39-1.61"/>
                                    <line x1="2" y1="2" x2="22" y2="22"/>
                                </svg>
                            </button>
                        </div>
                        @error('password')
                            <p class="mt-1.5 pl-3 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <label class="flex items-center gap-2 pl-2 text-xs font-medium text-[#64678A] cursor-pointer">
                        <input type="checkbox" name="remember" value="1" class="rounded border-[#E4E2F2] text-[#4B42E8] focus:ring-[#4B42E8]">
                        <span>Keep me signed in</span>
                    </label>

                    <button type="submit"
                            class="w-full rounded-full bg-[#4B42E8] px-5 py-3.5 text-sm font-bold text-white shadow-sm hover:bg-[#3D34D6] transition cursor-pointer">
                        Sign In
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection
