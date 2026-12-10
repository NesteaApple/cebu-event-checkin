@extends('layouts.app')

@section('title', 'Audit Log · Organizer')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-slate-900">Audit Log</h1>
                <p class="mt-1 text-sm text-slate-600">
                    Permanent trail of who performed each key event, registration, waitlist, and check-in action (Cebu time).
                </p>
            </div>

            <form method="GET" action="{{ route('staff.audit-logs.index') }}" class="flex items-center gap-2">
                <select name="action" onchange="this.form.submit()"
                        class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm font-semibold text-slate-800">
                    <option value="">All actions</option>
                    @foreach ($availableActions as $key => $label)
                        <option value="{{ $key }}" @selected($actionFilter === $key)>{{ $label }}</option>
                    @endforeach
                </select>
                @if ($actionFilter !== '')
                    <a href="{{ route('staff.audit-logs.index') }}"
                       class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                        Reset
                    </a>
                @endif
            </form>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white shadow-xs overflow-hidden">
            @if ($logs->isEmpty())
                <div class="p-8 text-center text-sm text-slate-500">No audit entries recorded yet.</div>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-sm">
                        <thead class="bg-slate-50 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                            <tr>
                                <th class="px-4 py-3">When (PHT)</th>
                                <th class="px-4 py-3">Who</th>
                                <th class="px-4 py-3">Action</th>
                                <th class="px-4 py-3">Details</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($logs as $log)
                                @php
                                    $badgeStyle = match($log->action) {
                                        'checkin.recorded', 'waitlist.promoted', 'event.created' => 'bg-emerald-100 text-emerald-800',
                                        'checkin.undone', 'event.status_changed', 'event.updated' => 'bg-amber-100 text-amber-900',
                                        'registration.cancelled' => 'bg-rose-100 text-rose-800',
                                        default => 'bg-indigo-100 text-indigo-800',
                                    };
                                    $meta = $log->metadata ?? [];
                                @endphp
                                <tr class="hover:bg-slate-50/70">
                                    <td class="px-4 py-3 text-xs text-slate-600 whitespace-nowrap">
                                        {{ $log->created_at->timezone('Asia/Manila')->format('M j, Y · g:i:s A') }}
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap">
                                        @if ($log->staffUser)
                                            <div class="font-semibold text-slate-900">{{ $log->staffUser->name }}</div>
                                            <div class="text-xs text-slate-500">{{ $log->staffUser->username }} ({{ str_replace('_', ' ', $log->staffUser->role) }})</div>
                                        @else
                                            <span class="font-medium text-slate-600">Attendee (Self-service)</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap">
                                        <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-bold {{ $badgeStyle }}">
                                            {{ $availableActions[$log->action] ?? $log->action }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-xs text-slate-700">
                                        @if (!empty($meta['title']))
                                            <span class="font-semibold text-slate-900">{{ $meta['title'] }}</span>
                                        @endif
                                        @if (!empty($meta['attendee_name']))
                                            <span class="font-semibold text-slate-900">{{ $meta['attendee_name'] }}</span>
                                        @endif
                                        @if (!empty($meta['ticket_code']))
                                            <span class="ml-1 font-mono text-slate-500">({{ $meta['ticket_code'] }})</span>
                                        @endif
                                        @if (!empty($meta['from']) && !empty($meta['to']))
                                            <span class="ml-1 text-slate-600">{{ ucfirst($meta['from']) }} → {{ ucfirst($meta['to']) }}</span>
                                        @endif
                                        @if (!empty($meta['username']) && $log->action === 'staff.created')
                                            <span class="font-semibold text-slate-900">{{ $meta['name'] ?? '' }}</span>
                                            <span class="text-slate-500">({{ $meta['username'] }}, {{ $meta['role'] ?? '' }})</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if ($logs->hasPages())
                    <div class="px-4 py-3 border-t border-slate-100">
                        {{ $logs->links() }}
                    </div>
                @endif
            @endif
        </div>
    </div>
@endsection
