@extends('layouts.app')

@section('title', 'Your Ticket · ' . $event->title)

@section('content')
    <div class="max-w-md mx-auto">
        <div class="rounded-[28px] bg-white shadow-xl shadow-indigo-950/10 ring-1 ring-[#E4E2F2] overflow-hidden">
            {{-- Midnight Navy Boarding-Pass Header --}}
            <div class="bg-[#080C54] px-6 pt-6 pb-11 text-white"
                 style="background-image: radial-gradient(circle at 85% 15%, rgba(75, 66, 232, 0.5), transparent 60%);">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-[11px] font-bold uppercase tracking-widest text-indigo-300">
                        Digital Event Pass
                    </span>

                    @if ($registration->isConfirmed())
                        <span class="inline-flex items-center rounded-full bg-emerald-400/20 border border-emerald-300/40 px-3 py-0.5 text-xs font-bold text-emerald-100">
                            ✓ Confirmed
                        </span>
                    @elseif ($registration->isCheckedIn())
                        <span class="inline-flex items-center rounded-full bg-amber-400/25 border border-amber-300/50 px-3 py-0.5 text-xs font-bold text-amber-100">
                            ✓ Checked In
                        </span>
                    @elseif ($registration->isWaitlisted())
                        <span class="inline-flex items-center rounded-full bg-white/20 px-3 py-0.5 text-xs font-bold text-white">
                            Waitlist #{{ $waitlistPosition }}
                        </span>
                    @else
                        <span class="inline-flex items-center rounded-full bg-rose-500/40 px-3 py-0.5 text-xs font-bold text-rose-100">
                            Cancelled
                        </span>
                    @endif
                </div>

                <h1 class="mt-3 text-xl sm:text-2xl font-extrabold leading-snug tracking-tight">
                    {{ $event->title }}
                </h1>
                <p class="mt-1 text-sm text-indigo-200">
                    {{ $event->formattedDate() }} · {{ $event->formattedTimeRange() }}
                </p>
            </div>

            {{-- Pure-White Elevated Pass Body --}}
            <div class="-mt-5 bg-white rounded-t-[28px] relative">
                {{-- QR Section with AirPortr Viewfinder Brackets & Stub Notches --}}
                <div class="relative px-6 py-7 flex flex-col items-center text-center border-b-2 border-dashed border-[#E4E2F2]">
                    <span aria-hidden="true" class="absolute -left-3.5 -bottom-3.5 h-7 w-7 rounded-full bg-[#F3F2FA] border border-[#E4E2F2]"></span>
                    <span aria-hidden="true" class="absolute -right-3.5 -bottom-3.5 h-7 w-7 rounded-full bg-[#F3F2FA] border border-[#E4E2F2]"></span>

                    @if ($qrSvg)
                        <div id="ticket-qr-code" class="qr-brackets p-3 bg-white rounded-2xl max-w-[240px] w-full flex justify-center" data-tour="ticket-qr">
                            <div class="qr-brackets-inner [&>svg]:max-w-full [&>svg]:h-auto">
                                {!! $qrSvg !!}
                            </div>
                        </div>
                        <p class="mt-4 text-xs font-medium text-[#64678A]">
                            Show this QR code to staff at the entrance for instant check-in.
                        </p>
                    @elseif ($registration->isWaitlisted())
                        <div class="w-full rounded-2xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-950">
                            <p class="font-bold">You are #{{ $waitlistPosition }} on the waitlist</p>
                            <p class="mt-1 text-xs text-amber-800 leading-relaxed">
                                Waitlisted passes do not show an active QR code until a seat opens and staff confirms your spot.
                            </p>
                        </div>
                    @else
                        <div class="w-full rounded-2xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-950">
                            <p class="font-bold">Ticket Cancelled</p>
                            <p class="mt-1 text-xs text-rose-800">
                                This ticket is no longer valid for door check-in.
                            </p>
                        </div>
                    @endif

                    <div class="mt-5 w-full rounded-full bg-[#F3F2FA] border border-[#E4E2F2] pl-5 pr-2 py-2 flex items-center justify-between gap-2">
                        <div class="text-left min-w-0">
                            <div class="text-[10px] font-bold uppercase tracking-wider text-[#64678A]">Ticket Code</div>
                            <span id="ticket-code-value" class="font-mono text-sm sm:text-base font-extrabold tracking-wider text-[#111330] select-all truncate block">
                                {{ $registration->ticket_code }}
                            </span>
                        </div>
                        <button type="button" id="copy-code-btn"
                                class="shrink-0 rounded-full bg-[#080C54] px-4 py-2 text-xs font-bold text-white hover:bg-[#4B42E8] transition cursor-pointer">
                            Copy
                        </button>
                    </div>
                </div>

                {{-- Attendee & Venue Details --}}
                <dl class="px-6 py-5 space-y-3 text-sm">
                    <div class="flex justify-between gap-4">
                        <dt class="text-[#64678A] font-medium">Attendee</dt>
                        <dd class="font-bold text-[#111330] text-right">{{ $registration->full_name }}</dd>
                    </div>
                    <div class="flex justify-between gap-4">
                        <dt class="text-[#64678A] font-medium">Venue</dt>
                        <dd class="font-semibold text-[#111330] text-right">{{ $event->venue }}</dd>
                    </div>
                    <div class="flex justify-between gap-4">
                        <dt class="text-[#64678A] font-medium">Email</dt>
                        <dd class="text-[#4B4E6D] text-right break-all">{{ $registration->email }}</dd>
                    </div>
                    <div class="flex justify-between gap-4">
                        <dt class="text-[#64678A] font-medium">Mobile</dt>
                        <dd class="text-[#4B4E6D] text-right">{{ $registration->mobile }}</dd>
                    </div>
                    @if ($registration->isCheckedIn())
                        <div class="flex justify-between gap-4 pt-2 border-t border-[#F0EEF9]">
                            <dt class="text-[#64678A] font-medium">Checked In At</dt>
                            <dd class="font-bold text-emerald-700 text-right">{{ $registration->formattedCheckedInTime() }}</dd>
                        </div>
                    @endif
                </dl>

                @if ($registration->isConfirmed() || $registration->isWaitlisted())
                    <div class="px-6 pb-6 pt-2">
                        <form method="POST" action="{{ route('tickets.cancel', $registration) }}"
                              onsubmit="return confirm('Cancel this registration? Your seat will be released immediately.');">
                            @csrf
                            <button type="submit"
                                    class="w-full rounded-full border border-rose-300 bg-rose-50 px-4 py-2.5 text-sm font-bold text-rose-700 hover:bg-rose-100 transition cursor-pointer">
                                Cancel My Registration
                            </button>
                        </form>
                    </div>
                @endif
            </div>
        </div>

        <div class="mt-5 flex items-center justify-between text-sm px-2">
            <a href="{{ route('events.index') }}" class="font-bold text-[#4B42E8] hover:text-[#080C54]">
                ← Back to events
            </a>
            <a href="{{ route('tickets.lookup.form') }}" class="font-semibold text-[#64678A] hover:text-[#111330]">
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
