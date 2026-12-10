<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use App\Services\QrCodeService;
use App\Services\RegistrationLifecycleService;
use App\Services\TicketCodeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TicketController extends Controller
{
    public function __construct(
        private readonly QrCodeService $qrCodes,
        private readonly TicketCodeService $ticketCodes,
        private readonly RegistrationLifecycleService $lifecycle,
    ) {}

    public function lookupForm(): View
    {
        return view('tickets.lookup');
    }

    public function lookup(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'ticket_code' => ['required', 'string', 'max:64'],
            'contact' => ['required', 'string', 'max:150'],
        ], [
            'ticket_code.required' => 'Please enter your ticket code.',
            'contact.required' => 'Please enter the email address or mobile number you registered with.',
        ]);

        $code = $this->ticketCodes->normalize($validated['ticket_code']);
        $contactRaw = trim($validated['contact']);
        $contactEmail = strtolower($contactRaw);
        $contactMobile = preg_replace('/\s+/', '', $contactRaw);

        $registration = Registration::where('ticket_code', $code)
            ->where(function ($query) use ($contactEmail, $contactMobile) {
                $query->where('email', $contactEmail)
                    ->orWhere('mobile', $contactMobile);
            })
            ->first();

        if (! $registration) {
            return redirect()
                ->route('tickets.lookup.form')
                ->withInput($request->only('ticket_code', 'contact'))
                ->withErrors(['lookup' => 'Ticket not found.']);
        }

        $verified = $request->session()->get('verified_tickets', []);
        $verified[] = $registration->id;
        $request->session()->put('verified_tickets', array_values(array_unique($verified)));

        return redirect()->route('tickets.show', $registration);
    }

    public function showSigned(Request $request, Registration $registration): RedirectResponse
    {
        $verified = $request->session()->get('verified_tickets', []);
        $verified[] = $registration->id;
        $request->session()->put('verified_tickets', array_values(array_unique($verified)));

        return redirect()->route('tickets.show', $registration);
    }

    public function show(Request $request, Registration $registration): View|RedirectResponse
    {
        $verified = $request->session()->get('verified_tickets', []);

        if (! in_array($registration->id, $verified, true)) {
            return redirect()
                ->route('tickets.lookup.form')
                ->withErrors(['lookup' => 'Ticket not found.']);
        }

        $registration->load('event');

        $qrSvg = $registration->hasActiveQr()
            ? $this->qrCodes->toSvg($registration->ticket_code, 220)
            : null;

        return view('tickets.show', [
            'registration' => $registration,
            'event' => $registration->event,
            'qrSvg' => $qrSvg,
            'waitlistPosition' => $registration->waitlistPosition(),
        ]);
    }

    public function cancel(Request $request, Registration $registration): RedirectResponse
    {
        $verified = $request->session()->get('verified_tickets', []);

        if (! in_array($registration->id, $verified, true)) {
            return redirect()
                ->route('tickets.lookup.form')
                ->withErrors(['lookup' => 'Ticket not found.']);
        }

        $this->lifecycle->cancel($registration, null);

        return redirect()
            ->route('tickets.show', $registration)
            ->with('success', 'Your registration has been cancelled and your spot has been freed.');
    }
}
