@extends('layouts.app')

@section('title', 'Your Ticket · ' . $event->title)

@section('content')
    <div class="max-w-md mx-auto">
        <div class="rounded-3xl border border-slate-200 bg-white shadow-lg shadow-slate-200/60 overflow-hidden">
            {{-- Boarding-Pass Header --}}
            <div class="bg-gradient-to-br from-indigo-600 to-indigo-700 px-6 py-6 text-white">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-[11px] font-bold uppercase tracking-widest text-indigo-200">
                        Digital Event Pass
                    </span>

                    @if ($registration->isConfirmed())
                        <span class="inline-flex items-center rounded-full bg-emerald-400/20 border border-emerald-200/40 px-2.5 py-0.5 text-xs font-bold text-white">
                            ✓ Confirmed
                        </span>
                    @elseif ($registration->isCheckedIn())
                        <span class="inline-flex items-center rounded-full bg-amber-400/25 border border-amber-200/50 px-2.5 py-0.5 text-xs font-bold text-white">
                            ✓ Checked In
                        </span>
                    @elseif ($registration->isWaitlisted())
                        <span class="inline-flex items-center rounded-full bg-white/20 px-2.5 py-0.5 text-xs font-bold text-white">
                            Waitlist #{{ $waitlistPosition }}
                        </span>
                    @else
                        <span class="inline-flex items-center rounded-full bg-rose-500/40 px-2.5 py-0.5 text-xs font-bold text-white">
                            Cancelled
                        </span>
                    @endif
                </div>

                <h1 class="mt-2.5 text-xl sm:text-2xl font-extrabold leading-snug">
                    {{ $event->title }}
                </h1>
                <p class="mt-1 text-sm text-indigo-100">
                    {{ $event->formattedDate() }} · {{ $event->formattedTimeRange() }}
                </p>
            </div>

            {{-- QR Section with Ticket-Stub Perforation --}}
            <div class="relative px-6 py-7 flex flex-col items-center text-center border-b-2 border-dashed border-slate-200">
                <span aria-hidden="true" class="absolute -left-3.5 -bottom-3.5 h-7 w-7 rounded-full bg-slate-50 border border-slate-200"></span>
                <span aria-hidden="true" class="absolute -right-3.5 -bottom-3.5 h-7 w-7 rounded-full bg-slate-50 border border-slate-200"></span>

                @if ($qrSvg)
                    <div id="ticket-qr-code" class="rounded-2xl border border-slate-200 bg-white p-3.5 shadow-xs">
                        {!! $qrSvg !!}
                    </div>
                    <p class="mt-3 text-xs font-medium text-slate-500">
                        Show this QR code to staff at the entrance for instant check-in.
                    </p>
                @elseif ($registration->isWaitlisted())
                    <div class="w-full rounded-2xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900">
                        <p class="font-bold">You are #{{ $waitlistPosition }} on the waitlist</p>
                        <p class="mt-1 text-xs text-amber-800 leading-relaxed">
                            Waitlisted passes do not show an active QR code until a seat opens and staff confirms your spot.
                        </p>
                    </div>
                @else
                    <div class="w-full rounded-2xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-900">
                        <p class="font-bold">Ticket Cancelled</p>
                        <p class="mt-1 text-xs text-rose-800">
                            This ticket is no longer valid for door check-in.
                        </p>
                    </div>
                @endif

                <div class="mt-5 w-full rounded-2xl bg-slate-100/90 border border-slate-200/70 px-4 py-3">
                    <div class="text-[11px] font-bold uppercase tracking-wider text-slate-500">Ticket Code</div>
                    <div class="mt-1 flex items-center justify-center gap-2">
                        <span id="ticket-code-value" class="font-mono text-base sm:text-lg font-extrabold tracking-wider text-slate-900 select-all">
                            {{ $registration->ticket_code }}
                        </span>
                        <button type="button" id="copy-code-btn"
                                class="rounded-lg border border-slate-300 bg-white px-2.5 py-1 text-xs font-bold text-slate-700 hover:bg-slate-50 transition cursor-pointer">
                            Copy
                        </button>
                    </div>
                </div>
            </div>

            {{-- Attendee & Venue Details --}}
            <dl class="px-6 py-5 space-y-3 text-sm">
                <div class="flex justify-between gap-4">
                    <dt class="text-slate-500 font-medium">Attendee</dt>
                    <dd class="font-bold text-slate-900 text-right">{{ $registration->full_name }}</dd>
                </div>
                <div class="flex justify-between gap-4">
                    <dt class="text-slate-500 font-medium">Venue</dt>
                    <dd class="font-semibold text-slate-800 text-right">{{ $event->venue }}</dd>
                </div>
                <div class="flex justify-between gap-4">
                    <dt class="text-slate-500 font-medium">Email</dt>
                    <dd class="text-slate-700 text-right break-all">{{ $registration->email }}</dd>
                </div>
                <div class="flex justify-between gap-4">
                    <dt class="text-slate-500 font-medium">Mobile</dt>
                    <dd class="text-slate-700 text-right">{{ $registration->mobile }}</dd>
                </div>
                @if ($registration->isCheckedIn())
                    <div class="flex justify-between gap-4 pt-2 border-t border-slate-100">
                        <dt class="text-slate-500 font-medium">Checked In At</dt>
                        <dd class="font-bold text-emerald-700 text-right">{{ $registration->formattedCheckedInTime() }}</dd>
                    </div>
                @endif
            </dl>

            @if ($registration->isConfirmed() || $registration->isWaitlisted())
                <div class="px-6 pb-6 pt-2 border-t border-slate-100">
                    <form method="POST" action="{{ route('tickets.cancel', $registration) }}"
                          onsubmit="return confirm('Cancel this registration? Your seat will be released immediately.');">
                        @csrf
                        <button type="submit"
                                class="w-full rounded-xl border border-rose-300 bg-rose-50 px-4 py-2.5 text-sm font-bold text-rose-700 hover:bg-rose-100 transition cursor-pointer">
                            Cancel My Registration
                        </button>
                    </form>
                </div>
            @endif
        </div>

        <div class="mt-5 flex items-center justify-between text-sm px-1">
            <a href="{{ route('events.index') }}" class="font-semibold text-indigo-600 hover:text-indigo-800">
                ← Back to events
            </a>
            <a href="{{ route('tickets.lookup.form') }}" class="font-medium text-slate-600 hover:text-slate-900">
                Look up another ticket
            </a>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    const copyBtn = document.getElementById('copy-code-btn');
    if (copyBtn) {
        copyBtn.addEventListener('click', async () => {
            const code = document.getElementById('ticket-code-value').textContent.trim();
            try {
                await navigator.clipboard.writeText(code);
                copyBtn.textContent = 'Copied!';
                setTimeout(() => { copyBtn.textContent = 'Copy'; }, 1500);
            } catch (_) {
                copyBtn.textContent = 'Select code';
            }
        });
    }
</script>
@endpush
