<?php

use App\Http\Controllers\EventPublicController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\Staff\AttendeeController;
use App\Http\Controllers\Staff\AuthController;
use App\Http\Controllers\Staff\CheckInController;
use App\Http\Controllers\Staff\DashboardController;
use App\Http\Controllers\Staff\EventController;
use App\Http\Controllers\TicketController;
use Illuminate\Support\Facades\Route;

// Public Attendee Routes
Route::get('/', [EventPublicController::class, 'index'])->name('events.index');
Route::get('/events/{event}', [EventPublicController::class, 'show'])->name('events.show');
Route::post('/events/{event}/register', [RegistrationController::class, 'store'])->name('events.register');
Route::post('/events/{event}/waitlist', [RegistrationController::class, 'storeWaitlist'])->name('events.waitlist');

// Ticket Lookup, Mobile QR Ticket & Attendee Cancellation
Route::get('/tickets/lookup', [TicketController::class, 'lookupForm'])->name('tickets.lookup.form');
Route::post('/tickets/lookup', [TicketController::class, 'lookup'])
    ->middleware('throttle:ticket-lookup')
    ->name('tickets.lookup');
Route::get('/tickets/{registration}', [TicketController::class, 'show'])->name('tickets.show');
Route::post('/tickets/{registration}/cancel', [TicketController::class, 'cancel'])->name('tickets.cancel');

// Staff Authentication
Route::get('/staff/login', [AuthController::class, 'showLogin'])->name('staff.login');
Route::post('/staff/login', [AuthController::class, 'login'])->name('staff.login.submit');

// Protected Staff Routes (Enforced server-side via auth:staff middleware)
Route::prefix('staff')->name('staff.')->middleware('auth:staff')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboard (Level 2)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Event Management (Level 2)
    Route::get('/events', [EventController::class, 'index'])->name('events.index');
    Route::get('/events/create', [EventController::class, 'create'])->name('events.create');
    Route::post('/events', [EventController::class, 'store'])->name('events.store');
    Route::get('/events/{event}/edit', [EventController::class, 'edit'])->name('events.edit');
    Route::put('/events/{event}', [EventController::class, 'update'])->name('events.update');
    Route::patch('/events/{event}/status', [EventController::class, 'updateStatus'])->name('events.status');

    // Door Check-in
    Route::get('/check-in', [CheckInController::class, 'index'])->name('checkin.index');
    Route::post('/check-in/scan', [CheckInController::class, 'scan'])
        ->middleware('throttle:staff-checkin')
        ->name('checkin.scan');

    // Attendee List, Waitlist Promotion, Cancellation, Undo Check-in, CSV Export
    Route::get('/attendees', [AttendeeController::class, 'redirectToDefault'])->name('attendees.default');
    Route::get('/events/{event}/attendees', [AttendeeController::class, 'index'])->name('attendees.index');
    Route::get('/events/{event}/attendees/export', [AttendeeController::class, 'exportCsv'])->name('attendees.export');
    Route::post('/events/{event}/promote-waitlist', [AttendeeController::class, 'promoteWaitlist'])->name('attendees.promote');
    Route::post('/registrations/{registration}/cancel', [AttendeeController::class, 'cancel'])->name('registrations.cancel');
    Route::post('/registrations/{registration}/undo-checkin', [AttendeeController::class, 'undoCheckIn'])->name('registrations.undo');
});
