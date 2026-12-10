@extends('layouts.app')

@section('title', ($isEdit ? 'Edit Event' : 'Create Event') . ' · Staff')

@section('content')
    <div class="max-w-2xl mx-auto">
        <div class="mb-4">
            <a href="{{ route('staff.events.index') }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-800">
                ← Back to Manage Events
            </a>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 sm:p-7 shadow-xs">
            <h1 class="text-2xl font-extrabold tracking-tight text-slate-900">
                {{ $isEdit ? 'Edit Event' : 'Create New Event' }}
            </h1>
            <p class="mt-1 text-sm text-slate-600">
                Times are in Cebu local time (Asia/Manila, UTC+8).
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
                        <label for="title" class="block text-sm font-semibold text-slate-800">Event Title</label>
                        <input id="title" name="title" type="text" required
                               value="{{ old('title', $event->title) }}"
                               placeholder="e.g. Cebu Web Dev Night 2026"
                               class="mt-1.5 block w-full rounded-xl border px-3.5 py-2.5 text-sm {{ $errors->has('title') ? 'border-rose-400 bg-rose-50/40' : 'border-slate-300' }}">
                        @error('title')
                            <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="code_prefix" class="block text-sm font-semibold text-slate-800">Ticket Prefix</label>
                        <input id="code_prefix" name="code_prefix" type="text" maxlength="6"
                               value="{{ old('code_prefix', $event->code_prefix) }}"
                               placeholder="e.g. CDM"
                               class="mt-1.5 block w-full rounded-xl border px-3.5 py-2.5 text-sm font-mono uppercase {{ $errors->has('code_prefix') ? 'border-rose-400 bg-rose-50/40' : 'border-slate-300' }}">
                        <p class="mt-1 text-xs text-slate-500">Optional (auto-generated)</p>
                        @error('code_prefix')
                            <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="venue" class="block text-sm font-semibold text-slate-800">Venue</label>
                    <input id="venue" name="venue" type="text" required
                           value="{{ old('venue', $event->venue) }}"
                           placeholder="e.g. Ayala Center Cebu, Function Room 2"
                           class="mt-1.5 block w-full rounded-xl border px-3.5 py-2.5 text-sm {{ $errors->has('venue') ? 'border-rose-400 bg-rose-50/40' : 'border-slate-300' }}">
                    @error('venue')
                        <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="description" class="block text-sm font-semibold text-slate-800">Description</label>
                    <textarea id="description" name="description" rows="4" required
                              placeholder="What attendees should expect at this event..."
                              class="mt-1.5 block w-full rounded-xl border px-3.5 py-2.5 text-sm {{ $errors->has('description') ? 'border-rose-400 bg-rose-50/40' : 'border-slate-300' }}">{{ old('description', $event->description) }}</textarea>
                    @error('description')
                        <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid gap-4 sm:grid-cols-3">
                    <div>
                        <label for="event_date" class="block text-sm font-semibold text-slate-800">Event Date</label>
                        <input id="event_date" name="event_date" type="date" required
                               value="{{ $defaultDate }}"
                               class="mt-1.5 block w-full rounded-xl border px-3.5 py-2.5 text-sm {{ $errors->has('event_date') ? 'border-rose-400 bg-rose-50/40' : 'border-slate-300' }}">
                        @error('event_date')
                            <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="start_time" class="block text-sm font-semibold text-slate-800">Start Time</label>
                        <input id="start_time" name="start_time" type="time" required
                               value="{{ $defaultStart }}"
                               class="mt-1.5 block w-full rounded-xl border px-3.5 py-2.5 text-sm {{ $errors->has('start_time') ? 'border-rose-400 bg-rose-50/40' : 'border-slate-300' }}">
                        @error('start_time')
                            <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="end_time" class="block text-sm font-semibold text-slate-800">End Time</label>
                        <input id="end_time" name="end_time" type="time" required
                               value="{{ $defaultEnd }}"
                               class="mt-1.5 block w-full rounded-xl border px-3.5 py-2.5 text-sm {{ $errors->has('end_time') ? 'border-rose-400 bg-rose-50/40' : 'border-slate-300' }}">
                        @error('end_time')
                            <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="capacity" class="block text-sm font-semibold text-slate-800">Capacity (Seats)</label>
                        <input id="capacity" name="capacity" type="number" min="1" required
                               value="{{ old('capacity', $event->capacity) }}"
                               class="mt-1.5 block w-full rounded-xl border px-3.5 py-2.5 text-sm {{ $errors->has('capacity') ? 'border-rose-400 bg-rose-50/40' : 'border-slate-300' }}">
                        @if ($isEdit && $registeredCount > 0)
                            <p class="mt-1 text-xs text-slate-500">
                                Currently <strong>{{ $registeredCount }}</strong> registered (minimum allowed capacity).
                            </p>
                        @endif
                        @error('capacity')
                            <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="status" class="block text-sm font-semibold text-slate-800">Status</label>
                        <select id="status" name="status"
                                class="mt-1.5 block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm font-semibold">
                            <option value="draft" @selected(old('status', $event->status) === 'draft')>Draft (hidden from attendees)</option>
                            <option value="published" @selected(old('status', $event->status) === 'published')>Published (open to attendees)</option>
                            <option value="closed" @selected(old('status', $event->status) === 'closed')>Closed (stops registrations)</option>
                        </select>
                        @error('status')
                            <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="pt-2 flex items-center justify-end gap-3">
                    <a href="{{ route('staff.events.index') }}"
                       class="rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                        Cancel
                    </a>
                    <button type="submit"
                            class="rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-bold text-white hover:bg-indigo-700 transition cursor-pointer">
                        {{ $isEdit ? 'Save Changes' : 'Create Event' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
