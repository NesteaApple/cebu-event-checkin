@extends('layouts.staff')

@section('title', 'Staff Accounts · Organizer')

@section('content')
    <div class="grid gap-8 lg:grid-cols-12 items-start">
        <section class="lg:col-span-7 min-w-0 space-y-5">
            <div>
                <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-[#111330]">Staff Accounts</h1>
                <p class="mt-1.5 text-sm text-[#64678A] leading-relaxed">
                    <strong>Organizers</strong> manage events, staff, waitlist promotions, and audit logs.
                    <strong>Door Staff</strong> can only check in attendees and view attendee lists.
                </p>
            </div>

            <div class="rounded-3xl border border-[#E4E2F2] bg-white shadow-xs overflow-hidden">
                <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-[#F0EEF9] text-sm">
                    <thead class="bg-[#FAF9FE] text-left text-[11px] font-bold uppercase tracking-wider text-[#64678A]">
                        <tr>
                            <th class="px-5 py-4">Member</th>
                            <th class="px-4 py-4">Username</th>
                            <th class="px-5 py-4 text-right">Role</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#F0EEF9]">
                        @foreach ($staffUsers as $user)
                            @php
                                $cleanName = trim(preg_replace('/\s*\([^)]*\)\s*/', '', $user->name));
                                $parts = preg_split('/\s+/', $cleanName);
                                $init = strtoupper(substr($parts[0] ?? 'S', 0, 1) . substr($parts[1] ?? '', 0, 1));
                            @endphp
                            <tr class="hover:bg-[#FAF9FE] transition">
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3">
                                        <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-full text-xs font-bold {{ $user->isOrganizer() ? 'bg-[#080C54] text-white' : 'bg-[#E6E3FA] text-[#1E1B5E]' }}">
                                            {{ $init }}
                                        </span>
                                        <span class="font-bold text-[#111330]">{{ $user->name }}</span>
                                    </div>
                                </td>
                                <td class="px-4 py-4 font-mono text-xs text-[#4B4E6D]">{{ $user->username }}</td>
                                <td class="px-5 py-4 text-right whitespace-nowrap">
                                    <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-bold {{ $user->isOrganizer() ? 'bg-[#E6E3FA] text-[#080C54]' : 'bg-slate-100 text-slate-700' }}">
                                        <span class="h-1.5 w-1.5 rounded-full {{ $user->isOrganizer() ? 'bg-[#4B42E8]' : 'bg-slate-400' }}"></span>
                                        {{ $user->isOrganizer() ? 'Organizer' : 'Door Staff' }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                </div>
            </div>
        </section>

        <section class="lg:col-span-5 min-w-0 rounded-3xl border border-[#E4E2F2] bg-white p-5 sm:p-7 shadow-sm h-fit">
            <div class="flex items-center gap-3">
                <span class="inline-flex h-10 w-10 items-center justify-center rounded-2xl bg-[#E6E3FA] text-[#4B42E8]">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><line x1="20" y1="8" x2="20" y2="14"/><line x1="23" y1="11" x2="17" y2="11"/></svg>
                </span>
                <div>
                    <h2 class="text-lg font-bold text-[#111330]">Add Staff Account</h2>
                    <p class="text-xs text-[#64678A]">Passwords are stored with bcrypt hashing.</p>
                </div>
            </div>

            <form method="POST" action="{{ route('staff.users.store') }}" class="mt-6 space-y-4" autocomplete="off" novalidate>
                @csrf

                <div>
                    <label for="name" class="block pl-3 text-xs font-bold text-[#111330] mb-1.5">Full Name</label>
                    <input id="name" name="name" type="text" required value="{{ old('name') }}"
                           autocomplete="off" placeholder="e.g. Alex Cruz"
                           class="block w-full rounded-full border px-4 py-3 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-[#4B42E8] {{ $errors->has('name') ? 'border-rose-400' : 'border-[#E4E2F2]' }}">
                    @error('name')
                        <p class="mt-1 pl-3 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="username" class="block pl-3 text-xs font-bold text-[#111330] mb-1.5">Username</label>
                    <input id="username" name="username" type="text" required value="{{ old('username') }}"
                           autocomplete="new-username" placeholder="e.g. alex_door"
                           class="block w-full rounded-full border px-4 py-3 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-[#4B42E8] {{ $errors->has('username') ? 'border-rose-400' : 'border-[#E4E2F2]' }}">
                    @error('username')
                        <p class="mt-1 pl-3 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block pl-3 text-xs font-bold text-[#111330] mb-1.5">Password (min 8 chars)</label>
                    <input id="password" name="password" type="password" required
                           autocomplete="new-password" placeholder="Create a strong password"
                           class="block w-full rounded-full border px-4 py-3 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-[#4B42E8] {{ $errors->has('password') ? 'border-rose-400' : 'border-[#E4E2F2]' }}">
                    @error('password')
                        <p class="mt-1 pl-3 text-xs font-medium text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="role" class="block pl-3 text-xs font-bold text-[#111330] mb-1.5">Role</label>
                    <select id="role" name="role"
                            class="block w-full rounded-full border border-[#E4E2F2] bg-white px-4 py-3 text-sm font-bold text-[#111330] focus:outline-none focus:ring-2 focus:ring-[#4B42E8]">
                        <option value="door_staff" @selected(old('role') === 'door_staff')>Door Staff (Check-in only)</option>
                        <option value="organizer" @selected(old('role') === 'organizer')>Organizer (Full management)</option>
                    </select>
                </div>

                <button type="submit"
                        class="btn-lift mt-2 w-full inline-flex items-center justify-center gap-2 rounded-full bg-[#4B42E8] px-5 py-3.5 text-sm font-bold text-white hover:bg-[#3D34D6] shadow-xs cursor-pointer">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M12 5v14M5 12h14"/></svg>
                    <span>Create Staff Account</span>
                </button>
            </form>
        </section>
    </div>
@endsection
