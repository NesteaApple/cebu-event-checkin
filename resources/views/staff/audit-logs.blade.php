@extends('layouts.staff')

@section('title', 'Audit Log · Organizer')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-[#111330]">Audit Log</h1>
                <p class="mt-1 text-sm text-[#64678A]">
                    Permanent trail of who performed each event, registration, waitlist, and check-in action (Cebu time).
                </p>
            </div>

            <form method="GET" action="{{ route('staff.audit-logs.index') }}" class="flex items-center gap-2">
                <select name="action" onchange="this.form.submit()"
                        class="rounded-full border border-[#E4E2F2] bg-white px-4 py-2 text-sm font-bold text-[#111330]">
                    <option value="">All actions</option>
                    @foreach ($availableActions as $key => $label)
                        <option value="{{ $key }}" @selected($actionFilter === $key)>{{ $label }}</option>
                    @endforeach
                </select>
                @if ($actionFilter !== '')
                    <a href="{{ route('staff.audit-logs.index') }}"
                       class="rounded-full border border-[#E4E2F2] bg-white px-4 py-2 text-xs font-bold text-[#64678A] hover:bg-[#F3F2FA]">
                        Reset
                    </a>
                @endif
            </form>
        </div>

        <div class="rounded-3xl border border-[#E4E2F2] bg-white shadow-sm overflow-hidden">
            @if ($logs->isEmpty())
                <div class="p-10 text-center text-sm text-[#64678A]">No audit entries recorded yet.</div>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-[#F0EEF9] text-sm">
                        <thead class="bg-[#FAF9FE] text-left text-[11px] font-bold uppercase tracking-wider text-[#64678A]">
                            <tr>
                                <th class="px-5 py-3.5">When (PHT)</th>
                                <th class="px-4 py-3.5">Who</th>
                                <th class="px-4 py-3.5">Action</th>
                                <th class="px-5 py-3.5">Details</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#F0EEF9]">
                            @foreach ($logs as $log)
                                @php
                                    $badgeStyle = match($log->action) {
                                        'checkin.recorded', 'waitlist.promoted', 'event.created' => 'bg-emerald-50 text-emerald-800 border border-emerald-200/70',
                                        'checkin.undone', 'event.status_changed', 'event.updated' => 'bg-amber-50 text-amber-900 border border-amber-200/70',
                                        'registration.cancelled' => 'bg-rose-50 text-rose-800 border border-rose-200/70',
                                        default => 'bg-[#E6E3FA] text-[#080C54]',
                                    };
                                    $meta = $log->metadata ?? [];
                                @endphp
                                <tr class="hover:bg-[#FAF9FE] transition">
                                    <td class="px-5 py-3.5 text-xs text-[#64678A] whitespace-nowrap">
                                        {{ $log->created_at->timezone('Asia/Manila')->format('M j, Y · g:i:s A') }}
                                    </td>
                                    <td class="px-4 py-3.5 whitespace-nowrap">
                                        @if ($log->staffUser)
                                            <div class="font-bold text-[#111330]">{{ $log->staffUser->name }}</div>
                                            <div class="text-xs text-[#64678A]">{{ $log->staffUser->username }} ({{ str_replace('_', ' ', $log->staffUser->role) }})</div>
                                        @else
                                            <span class="font-medium text-[#64678A]">Attendee (Self-service)</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3.5 whitespace-nowrap">
                                        <span class="inline-flex rounded-full px-3 py-0.5 text-xs font-bold {{ $badgeStyle }}">
                                            {{ $availableActions[$log->action] ?? $log->action }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-3.5 text-xs text-[#4B4E6D]">
                                        @if (!empty($meta['title']))
                                            <span class="font-bold text-[#111330]">{{ $meta['title'] }}</span>
                                        @endif
                                        @if (!empty($meta['attendee_name']))
                                            <span class="font-bold text-[#111330]">{{ $meta['attendee_name'] }}</span>
                                        @endif
                                        @if (!empty($meta['ticket_code']))
                                            <span class="ml-1 font-mono text-[#64678A]">({{ $meta['ticket_code'] }})</span>
                                        @endif
                                        @if (!empty($meta['from']) && !empty($meta['to']))
                                            <span class="ml-1 text-[#4B4E6D]">{{ ucfirst($meta['from']) }} → {{ ucfirst($meta['to']) }}</span>
                                        @endif
                                        @if (!empty($meta['username']) && $log->action === 'staff.created')
                                            <span class="font-bold text-[#111330]">{{ $meta['name'] ?? '' }}</span>
                                            <span class="text-[#64678A]">({{ $meta['username'] }}, {{ $meta['role'] ?? '' }})</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if ($logs->hasPages())
                    <div class="px-5 py-3.5 border-t border-[#F0EEF9]">
                        {{ $logs->links() }}
                    </div>
                @endif
            @endif
        </div>
    </div>
@endsection
