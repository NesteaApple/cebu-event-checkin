@extends('layouts.app')

@section('title', 'Find My Ticket · Cebu Events')

@section('content')
    <div class="max-w-md mx-auto my-6">
        <div class="rounded-[28px] bg-white shadow-xl shadow-indigo-950/10 ring-1 ring-[#E4E2F2] overflow-hidden">
            {{-- AirPortr Deep Navy Curved Header --}}
            <div class="bg-[#080C54] px-7 pt-7 pb-12 text-white"
                 style="background-image: radial-gradient(circle at 85% 15%, rgba(75, 66, 232, 0.5), transparent 60%);">
                <span class="inline-flex items-center rounded-full bg-white/15 px-3 py-1 text-[11px] font-semibold text-[#E6E3FA]">
                    Ticket Recovery
                </span>
                <h1 class="mt-3 text-2xl font-bold tracking-tight">Find My Ticket</h1>
                <p class="mt-1.5 text-sm text-indigo-100/90 leading-relaxed">
                    Enter your ticket code along with the email address or mobile number you registered with.
                </p>
            </div>

            {{-- Elevated Pure-White Rounded Sheet --}}
            <div class="-mt-6 bg-white rounded-t-[28px] px-7 py-7 relative" data-tour="lookup-card">
                @if ($errors->has('lookup'))
                    <div class="mb-4 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-semibold text-rose-900" role="alert">
                        {{ $errors->first('lookup') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('tickets.lookup') }}" class="space-y-4" novalidate>
                    @csrf

                    <div>
                        <label for="ticket_code" class="block pl-3 text-xs font-bold text-[#111330] mb-1">Ticket Code</label>
                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-4 flex items-center text-[#4B42E8]">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><path d="M14 14h3v3h-3z"/></svg>
                            </span>
                            <input id="ticket_code" name="ticket_code" type="text" required value="{{ old('ticket_code') }}"
                                   placeholder="e.g. CDM-7K3P9Q4M-9F2A8C"
                                   class="block w-full rounded-full border pl-11 pr-4 py-3 text-sm font-mono uppercase focus:outline-none focus:ring-2 focus:ring-[#4B42E8] {{ $errors->has('ticket_code') ? 'border-rose-400 bg-rose-50/40' : 'border-[#E4E2F2] bg-white' }}">
                        </div>
                        @error('ticket_code')
                            <p class="mt-1.5 pl-3 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="contact" class="block pl-3 text-xs font-bold text-[#111330] mb-1">Email Address or Mobile Number</label>
                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-4 flex items-center text-[#4B42E8]">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 7L2 7"/></svg>
                            </span>
                            <input id="contact" name="contact" type="text" required value="{{ old('contact') }}"
                                   placeholder="name@example.com or 09171234567"
                                   class="block w-full rounded-full border pl-11 pr-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#4B42E8] {{ $errors->has('contact') ? 'border-rose-400 bg-rose-50/40' : 'border-[#E4E2F2] bg-white' }}">
                        </div>
                        @error('contact')
                            <p class="mt-1.5 pl-3 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit"
                            class="mt-2 w-full rounded-full bg-[#4B42E8] px-5 py-3.5 text-sm font-bold text-white shadow-sm hover:bg-[#3D34D6] transition cursor-pointer">
                        View My Ticket
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection
