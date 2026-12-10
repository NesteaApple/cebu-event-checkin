@extends('layouts.staff')

@section('title', ($isEdit ? 'Edit Event' : 'Create Event') . ' · Cebu Events Staff')

@section('content')
    <div class="max-w-2xl mx-auto">
        <div class="mb-4">
            <a href="{{ route('staff.events.index') }}" class="text-sm font-bold text-[#4B42E8] hover:text-[#080C54]">
                ← Back to Manage Events
            </a>
        </div>

        <div class="rounded-3xl border border-[#E4E2F2] bg-white p-6 sm:p-8 shadow-sm">
            <h1 class="text-2xl font-extrabold tracking-tight text-[#111330]">
                {{ $isEdit ? 'Edit Event' : 'Create New Event' }}
            </h1>
            <p class="mt-1 text-sm text-[#64678A]">
                All times are in Cebu local time (Asia/Manila, UTC+8).
            </p>

            @php
                $defaultDate = old('event_date', $event->starts_at?->timezone('Asia/Manila')->format('Y-m-d'));
                $defaultStart = old('start_time', $event->starts_at?->timezone('Asia/Manila')->format('H:i'));
                $defaultEnd = old('end_time', $event->ends_at?->timezone('Asia/Manila')->format('H:i'));
            @endphp

            <form method="POST"
                  action="{{ $isEdit ? route('staff.events.update', $event) : route('staff.events.store') }}"
                  class="mt-6 space-y-5" novalidate>
                @csrf
                @if ($isEdit)
                    @method('PUT')
                @endif

                <div class="grid gap-4 sm:grid-cols-3">
                    <div class="sm:col-span-2">
                        <label for="title" class="block pl-3 text-xs font-bold text-[#111330] mb-1">Event Title</label>
                        <input id="title" name="title" type="text" required
                               value="{{ old('title', $event->title) }}"
                               placeholder="e.g. Cebu Web Dev Night 2026"
                               class="block w-full rounded-full border px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#4B42E8] {{ $errors->has('title') ? 'border-rose-400 bg-rose-50/40' : 'border-[#E4E2F2]' }}">
                        @error('title')
                            <p class="mt-1 pl-3 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="code_prefix" class="block pl-3 text-xs font-bold text-[#111330] mb-1">Ticket Prefix</label>
                        <input id="code_prefix" name="code_prefix" type="text" maxlength="6"
                               value="{{ old('code_prefix', $event->code_prefix) }}"
                               placeholder="e.g. CDM"
                               class="block w-full rounded-full border px-4 py-3 text-sm font-mono uppercase focus:outline-none focus:ring-2 focus:ring-[#4B42E8] {{ $errors->has('code_prefix') ? 'border-rose-400 bg-rose-50/40' : 'border-[#E4E2F2]' }}">
                        <p class="mt-1 pl-3 text-[11px] text-[#64678A]">Optional</p>
                        @error('code_prefix')
                            <p class="mt-1 pl-3 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="venue" class="block pl-3 text-xs font-bold text-[#111330] mb-1">Venue</label>
                    <input id="venue" name="venue" type="text" required
                           value="{{ old('venue', $event->venue) }}"
                           placeholder="e.g. Ayala Center Cebu, Function Room 2"
                           class="block w-full rounded-full border px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#4B42E8] {{ $errors->has('venue') ? 'border-rose-400 bg-rose-50/40' : 'border-[#E4E2F2]' }}">
                    @error('venue')
                        <p class="mt-1 pl-3 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="description" class="block pl-3 text-xs font-bold text-[#111330] mb-1">Description</label>
                    <textarea id="description" name="description" rows="4" required
                              placeholder="What attendees should expect at this event..."
                              class="block w-full rounded-2xl border px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#4B42E8] {{ $errors->has('description') ? 'border-rose-400 bg-rose-50/40' : 'border-[#E4E2F2]' }}">{{ old('description', $event->description) }}</textarea>
                    @error('description')
                        <p class="mt-1 pl-3 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid gap-4 sm:grid-cols-3">
                    <div>
                        <label for="event_date" class="block pl-3 text-xs font-bold text-[#111330] mb-1">Event Date</label>
                        <input id="event_date" name="event_date" type="date" required value="{{ $defaultDate }}"
                               class="block w-full rounded-full border px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#4B42E8] {{ $errors->has('event_date') ? 'border-rose-400 bg-rose-50/40' : 'border-[#E4E2F2]' }}">
                        @error('event_date')
                            <p class="mt-1 pl-3 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="start_time" class="block pl-3 text-xs font-bold text-[#111330] mb-1">Start Time</label>
                        <input id="start_time" name="start_time" type="time" required value="{{ $defaultStart }}"
                               class="block w-full rounded-full border px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#4B42E8] {{ $errors->has('start_time') ? 'border-rose-400 bg-rose-50/40' : 'border-[#E4E2F2]' }}">
                        @error('start_time')
                            <p class="mt-1 pl-3 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="end_time" class="block pl-3 text-xs font-bold text-[#111330] mb-1">End Time</label>
                        <input id="end_time" name="end_time" type="time" required value="{{ $defaultEnd }}"
                               class="block w-full rounded-full border px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#4B42E8] {{ $errors->has('end_time') ? 'border-rose-400 bg-rose-50/40' : 'border-[#E4E2F2]' }}">
                        @error('end_time')
                            <p class="mt-1 pl-3 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="capacity" class="block pl-3 text-xs font-bold text-[#111330] mb-1">Capacity (Seats)</label>
                        <input id="capacity" name="capacity" type="number" min="1" required
                               value="{{ old('capacity', $event->capacity) }}"
                               class="block w-full rounded-full border px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#4B42E8] {{ $errors->has('capacity') ? 'border-rose-400 bg-rose-50/40' : 'border-[#E4E2F2]' }}">
                        @if ($isEdit && $registeredCount > 0)
                            <p class="mt-1 pl-3 text-xs text-[#64678A]">
                                Currently <strong>{{ $registeredCount }}</strong> registered (minimum allowed capacity).
                            </p>
                        @endif
                        @error('capacity')
                            <p class="mt-1 pl-3 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="status" class="block pl-3 text-xs font-bold text-[#111330] mb-1">Status</label>
                        <select id="status" name="status"
                                class="block w-full rounded-full border border-[#E4E2F2] bg-white px-4 py-3 text-sm font-bold text-[#111330] focus:outline-none focus:ring-2 focus:ring-[#4B42E8]">
                            <option value="draft" @selected(old('status', $event->status) === 'draft')>Draft (hidden from attendees)</option>
                            <option value="published" @selected(old('status', $event->status) === 'published')>Published (open to attendees)</option>
                            <option value="closed" @selected(old('status', $event->status) === 'closed')>Closed (stops registrations)</option>
                        </select>
                        @error('status')
                            <p class="mt-1 pl-3 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="pt-3 flex items-center justify-end gap-3">
                    <a href="{{ route('staff.events.index') }}"
                       class="rounded-full border border-[#E4E2F2] bg-white px-5 py-2.5 text-sm font-bold text-[#64678A] hover:bg-[#F3F2FA]">
                        Cancel
                    </a>
                    <button type="submit"
                            class="rounded-full bg-[#4B42E8] px-6 py-2.5 text-sm font-bold text-white hover:bg-[#3D34D6] shadow-xs transition cursor-pointer">
                        {{ $isEdit ? 'Save Changes' : 'Create Event' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
