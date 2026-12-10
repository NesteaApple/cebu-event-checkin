<?php

use App\Http\Controllers\EventPublicController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\Staff\AttendeeController;
use App\Http\Controllers\Staff\AuthController;
use App\Http\Controllers\Staff\CheckInController;
use App\Http\Controllers\TicketController;
use Illuminate\Support\Facades\Route;

// Public Attendee Routes
Route::get('/', [EventPublicController::class, 'index'])->name('events.index');
Route::get('/events/{event}', [EventPublicController::class, 'show'])->name('events.show');
Route::post('/events/{event}/register', [RegistrationController::class, 'store'])->name('events.register');

// Ticket Lookup & Mobile QR Ticket
Route::get('/tickets/lookup', [TicketController::class, 'lookupForm'])->name('tickets.lookup.form');
Route::post('/tickets/lookup', [TicketController::class, 'lookup'])
    ->middleware('throttle:ticket-lookup')
    ->name('tickets.lookup');
Route::get('/tickets/{registration}', [TicketController::class, 'show'])->name('tickets.show');

// Staff Authentication
Route::get('/staff/login', [AuthController::class, 'showLogin'])->name('staff.login');
Route::post('/staff/login', [AuthController::class, 'login'])->name('staff.login.submit');

// Protected Staff Routes (Enforced server-side via auth:staff middleware)
Route::prefix('staff')->name('staff.')->middleware('auth:staff')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/check-in', [CheckInController::class, 'index'])->name('checkin.index');
    Route::post('/check-in/scan', [CheckInController::class, 'scan'])
        ->middleware('throttle:staff-checkin')
        ->name('checkin.scan');

    Route::get('/attendees', [AttendeeController::class, 'redirectToDefault'])->name('attendees.default');
    Route::get('/events/{event}/attendees', [AttendeeController::class, 'index'])->name('attendees.index');
});
