@extends('layouts.app')

@section('title', 'Find My Ticket · Cebu Event Check-in')

@section('content')
    <div class="max-w-md mx-auto">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 sm:p-7 shadow-xs">
            <h1 class="text-2xl font-extrabold tracking-tight text-slate-900">Find My Ticket</h1>
            <p class="mt-1.5 text-sm text-slate-600">
                Enter your ticket code and the email address or mobile number you registered with.
            </p>

            @if ($errors->has('lookup'))
                <div class="mt-4 rounded-xl border border-rose-300 bg-rose-50 px-4 py-3 text-sm font-semibold text-rose-900" role="alert">
                    {{ $errors->first('lookup') }}
                </div>
            @endif

            <form method="POST" action="{{ route('tickets.lookup') }}" class="mt-5 space-y-4" novalidate>
                @csrf

                <div>
                    <label for="ticket_code" class="block text-sm font-semibold text-slate-800">
                        Ticket Code
                    </label>
                    <input id="ticket_code" name="ticket_code" type="text" required
                           value="{{ old('ticket_code') }}"
                           placeholder="e.g. CDM-7K3P9Q4M-9F2A8C"
                           class="mt-1.5 block w-full rounded-xl border px-3.5 py-2.5 text-sm font-mono uppercase shadow-xs focus:outline-none focus:ring-2 focus:ring-indigo-500 {{ $errors->has('ticket_code') ? 'border-rose-400 bg-rose-50/40' : 'border-slate-300 bg-white' }}">
                    @error('ticket_code')
                        <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="contact" class="block text-sm font-semibold text-slate-800">
                        Email Address or Mobile Number
                    </label>
                    <input id="contact" name="contact" type="text" required
                           value="{{ old('contact') }}"
                           placeholder="name@example.com or 09171234567"
                           class="mt-1.5 block w-full rounded-xl border px-3.5 py-2.5 text-sm shadow-xs focus:outline-none focus:ring-2 focus:ring-indigo-500 {{ $errors->has('contact') ? 'border-rose-400 bg-rose-50/40' : 'border-slate-300 bg-white' }}">
                    @error('contact')
                        <p class="mt-1.5 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit"
                        class="w-full rounded-xl bg-indigo-600 px-4 py-3 text-sm font-bold text-white shadow-xs hover:bg-indigo-700 transition cursor-pointer">
                    View My Ticket
                </button>
            </form>
        </div>
    </div>
@endsection
