<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreRegistrationRequest;
use App\Models\Event;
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

        $verified = $request->session()->get('verified_tickets', []);
        $verified[] = $registration->id;
        $request->session()->put('verified_tickets', array_values(array_unique($verified)));

        return redirect()
            ->route('tickets.show', $registration)
            ->with('success', 'You are registered! Save or screenshot your QR ticket below.');
    }
}
