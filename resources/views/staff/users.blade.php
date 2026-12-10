@extends('layouts.staff')

@section('title', 'Staff Accounts · Organizer')

@section('content')
    <div class="grid gap-6 lg:grid-cols-5">
        <section class="lg:col-span-3 space-y-4">
            <div>
                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-[#111330]">Staff Accounts</h1>
                <p class="mt-1 text-sm text-[#64678A]">
                    <strong>Organizers</strong> manage events, staff, waitlist promotions, and audit logs.
                    <strong>Door Staff</strong> can only check in attendees and view attendee lists.
                </p>
            </div>

            <div class="rounded-3xl border border-[#E4E2F2] bg-white shadow-sm overflow-hidden">
                <table class="min-w-full divide-y divide-[#F0EEF9] text-sm">
                    <thead class="bg-[#FAF9FE] text-left text-[11px] font-bold uppercase tracking-wider text-[#64678A]">
                        <tr>
                            <th class="px-5 py-3.5">Name</th>
                            <th class="px-4 py-3.5">Username</th>
                            <th class="px-5 py-3.5">Role</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#F0EEF9]">
                        @foreach ($staffUsers as $user)
                            <tr class="hover:bg-[#FAF9FE] transition">
                                <td class="px-5 py-3.5 font-bold text-[#111330]">{{ $user->name }}</td>
                                <td class="px-4 py-3.5 font-mono text-xs text-[#4B4E6D]">{{ $user->username }}</td>
                                <td class="px-5 py-3.5">
                                    <span class="inline-flex rounded-full px-3 py-0.5 text-xs font-bold {{ $user->isOrganizer() ? 'bg-[#E6E3FA] text-[#080C54]' : 'bg-slate-100 text-slate-700' }}">
                                        {{ $user->isOrganizer() ? 'Organizer' : 'Door Staff' }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        <section class="lg:col-span-2 rounded-3xl border border-[#E4E2F2] bg-white p-6 shadow-sm h-fit">
            <h2 class="text-lg font-extrabold text-[#111330]">Add Staff Account</h2>
            <p class="mt-1 text-xs text-[#64678A]">Passwords are stored securely using bcrypt hashing.</p>

            <form method="POST" action="{{ route('staff.users.store') }}" class="mt-5 space-y-4" novalidate>
                @csrf

                <div>
                    <label for="name" class="block pl-3 text-xs font-bold text-[#111330] mb-1">Full Name</label>
                    <input id="name" name="name" type="text" required value="{{ old('name') }}"
                           placeholder="e.g. Alex Cruz"
                           class="block w-full rounded-full border px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#4B42E8] {{ $errors->has('name') ? 'border-rose-400' : 'border-[#E4E2F2]' }}">
                    @error('name')
                        <p class="mt-1 pl-3 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="username" class="block pl-3 text-xs font-bold text-[#111330] mb-1">Username</label>
                    <input id="username" name="username" type="text" required value="{{ old('username') }}"
                           placeholder="e.g. alex_door"
                           class="block w-full rounded-full border px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#4B42E8] {{ $errors->has('username') ? 'border-rose-400' : 'border-[#E4E2F2]' }}">
                    @error('username')
                        <p class="mt-1 pl-3 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block pl-3 text-xs font-bold text-[#111330] mb-1">Password (min 8 chars)</label>
                    <input id="password" name="password" type="password" required
                           class="block w-full rounded-full border px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-[#4B42E8] {{ $errors->has('password') ? 'border-rose-400' : 'border-[#E4E2F2]' }}">
                    @error('password')
                        <p class="mt-1 pl-3 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="role" class="block pl-3 text-xs font-bold text-[#111330] mb-1">Role</label>
                    <select id="role" name="role"
                            class="block w-full rounded-full border border-[#E4E2F2] bg-white px-4 py-3 text-sm font-bold text-[#111330] focus:outline-none focus:ring-2 focus:ring-[#4B42E8]">
                        <option value="door_staff" @selected(old('role') === 'door_staff')>Door Staff (Check-in only)</option>
                        <option value="organizer" @selected(old('role') === 'organizer')>Organizer (Full management)</option>
                    </select>
                </div>

                <button type="submit"
                        class="w-full rounded-full bg-[#4B42E8] px-5 py-3 text-sm font-bold text-white hover:bg-[#3D34D6] shadow-xs transition cursor-pointer">
                    Create Staff Account
                </button>
            </form>
        </section>
    </div>
@endsection
