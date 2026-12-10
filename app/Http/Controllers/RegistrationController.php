<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreRegistrationRequest;
use App\Models\Event;
use App\Models\Registration;
use App\Services\RegistrationService;
use Illuminate\Http\RedirectResponse;

class RegistrationController extends Controller
{
    public function __construct(
        private readonly RegistrationService $registrations,
    ) {}

    public function store(StoreRegistrationRequest $request, Event $event): RedirectResponse
    {
        $registration = $this->registrations->register(
            event: $event,
            data: $request->validated(),
            allowWaitlist: false,
        );

        $this->rememberTicketInSession($request, $registration);

        return redirect()
            ->route('tickets.show', $registration)
            ->with('success', 'You are registered! Save or screenshot your QR ticket below.');
    }

    public function storeWaitlist(StoreRegistrationRequest $request, Event $event): RedirectResponse
    {
        $registration = $this->registrations->register(
            event: $event,
            data: $request->validated(),
            allowWaitlist: true,
        );

        $this->rememberTicketInSession($request, $registration);

        if ($registration->isWaitlisted()) {
            $pos = $registration->waitlistPosition();

            return redirect()
                ->route('tickets.show', $registration)
                ->with('success', "You are #{$pos} on the waitlist. Save your ticket code to check your status anytime.");
        }

        return redirect()
            ->route('tickets.show', $registration)
            ->with('success', 'A spot opened up right in time—you are confirmed! Save your QR ticket below.');
    }

    private function rememberTicketInSession(StoreRegistrationRequest $request, Registration $registration): void
    {
        $verified = $request->session()->get('verified_tickets', []);
        $verified[] = $registration->id;
        $request->session()->put('verified_tickets', array_values(array_unique($verified)));
    }
}
