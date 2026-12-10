@extends('layouts.app')

@section('title', 'Staff Accounts · Organizer')

@section('content')
    <div class="grid gap-6 lg:grid-cols-5">
        <section class="lg:col-span-3 space-y-4">
            <div>
                <h1 class="text-2xl font-extrabold tracking-tight text-slate-900">Staff Accounts</h1>
                <p class="mt-1 text-sm text-slate-600">
                    <strong>Organizers</strong> manage events, staff, waitlist promotions, and audit logs.
                    <strong>Door Staff</strong> can only perform door check-in and view attendees.
                </p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white shadow-xs overflow-hidden">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-4 py-3">Name</th>
                            <th class="px-4 py-3">Username</th>
                            <th class="px-4 py-3">Role</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($staffUsers as $user)
                            <tr>
                                <td class="px-4 py-3 font-semibold text-slate-900">{{ $user->name }}</td>
                                <td class="px-4 py-3 font-mono text-xs text-slate-700">{{ $user->username }}</td>
                                <td class="px-4 py-3">
                                    <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-bold {{ $user->isOrganizer() ? 'bg-indigo-100 text-indigo-800' : 'bg-slate-200 text-slate-800' }}">
                                        {{ $user->isOrganizer() ? 'Organizer' : 'Door Staff' }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        <section class="lg:col-span-2 rounded-2xl border border-slate-200 bg-white p-6 shadow-xs h-fit">
            <h2 class="text-lg font-bold text-slate-900">Add Staff Account</h2>
            <p class="mt-1 text-xs text-slate-500">Passwords are stored securely using bcrypt hashing.</p>

            <form method="POST" action="{{ route('staff.users.store') }}" class="mt-4 space-y-4" novalidate>
                @csrf

                <div>
                    <label for="name" class="block text-sm font-semibold text-slate-800">Full Name</label>
                    <input id="name" name="name" type="text" required value="{{ old('name') }}"
                           placeholder="e.g. Alex Cruz"
                           class="mt-1 block w-full rounded-xl border px-3.5 py-2.5 text-sm {{ $errors->has('name') ? 'border-rose-400' : 'border-slate-300' }}">
                    @error('name')
                        <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="username" class="block text-sm font-semibold text-slate-800">Username</label>
                    <input id="username" name="username" type="text" required value="{{ old('username') }}"
                           placeholder="e.g. alex_door"
                           class="mt-1 block w-full rounded-xl border px-3.5 py-2.5 text-sm {{ $errors->has('username') ? 'border-rose-400' : 'border-slate-300' }}">
                    @error('username')
                        <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-semibold text-slate-800">Password (min 8 chars)</label>
                    <input id="password" name="password" type="password" required
                           class="mt-1 block w-full rounded-xl border px-3.5 py-2.5 text-sm {{ $errors->has('password') ? 'border-rose-400' : 'border-slate-300' }}">
                    @error('password')
                        <p class="mt-1 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="role" class="block text-sm font-semibold text-slate-800">Role</label>
                    <select id="role" name="role"
                            class="mt-1 block w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm font-semibold">
                        <option value="door_staff" @selected(old('role') === 'door_staff')>Door Staff (Check-in only)</option>
                        <option value="organizer" @selected(old('role') === 'organizer')>Organizer (Full management)</option>
                    </select>
                </div>

                <button type="submit"
                        class="w-full rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-bold text-white hover:bg-indigo-700 transition cursor-pointer">
                    Create Staff Account
                </button>
            </form>
        </section>
    </div>
@endsection
