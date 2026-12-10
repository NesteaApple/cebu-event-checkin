@extends('layouts.app')

@section('title', 'Staff Sign In · Cebu Event Check-in')

@section('content')
    <div class="max-w-md mx-auto">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 sm:p-7 shadow-xs">
            <div class="mb-5">
                <span class="inline-flex items-center rounded-full bg-indigo-50 px-2.5 py-1 text-xs font-bold text-indigo-700">
                    Staff Area
                </span>
                <h1 class="mt-2 text-2xl font-extrabold tracking-tight text-slate-900">Staff Sign In</h1>
                <p class="mt-1 text-sm text-slate-600">
                    Sign in to access door check-in and attendee lists.
                </p>
            </div>

            <form method="POST" action="{{ route('staff.login.submit') }}" class="space-y-4" novalidate>
                @csrf

                <div>
                    <label for="username" class="block text-sm font-semibold text-slate-800">
                        Username
                    </label>
                    <input id="username" name="username" type="text" required autofocus
                           value="{{ old('username') }}"
                           autocomplete="username"
                           class="mt-1.5 block w-full rounded-xl border px-3.5 py-2.5 text-sm shadow-xs focus:outline-none focus:ring-2 focus:ring-indigo-500 {{ $errors->has('username') ? 'border-rose-400 bg-rose-50/40' : 'border-slate-300 bg-white' }}">
                    @error('username')
                        <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-semibold text-slate-800">
                        Password
                    </label>
                    <input id="password" name="password" type="password" required
                           autocomplete="current-password"
                           class="mt-1.5 block w-full rounded-xl border px-3.5 py-2.5 text-sm shadow-xs focus:outline-none focus:ring-2 focus:ring-indigo-500 {{ $errors->has('password') ? 'border-rose-400 bg-rose-50/40' : 'border-slate-300 bg-white' }}">
                    @error('password')
                        <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <label class="flex items-center gap-2 text-sm text-slate-600 cursor-pointer">
                    <input type="checkbox" name="remember" value="1" class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                    <span>Keep me signed in</span>
                </label>

                <button type="submit"
                        class="w-full rounded-xl bg-indigo-600 px-4 py-3 text-sm font-bold text-white shadow-xs hover:bg-indigo-700 transition cursor-pointer">
                    Sign In
                </button>
            </form>
        </div>
    </div>
@endsection
