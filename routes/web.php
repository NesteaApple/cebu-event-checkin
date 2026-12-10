<?php

use App\Http\Controllers\EventPublicController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\Staff\AttendeeController;
use App\Http\Controllers\Staff\AuditLogController;
use App\Http\Controllers\Staff\AuthController;
use App\Http\Controllers\Staff\CheckInController;
use App\Http\Controllers\Staff\DashboardController;
use App\Http\Controllers\Staff\EventController;
use App\Http\Controllers\Staff\StaffUserController;
use App\Http\Controllers\TicketController;
use Illuminate\Support\Facades\Route;

// Public Attendee Routes
Route::get('/', [EventPublicController::class, 'index'])->name('events.index');
Route::get('/events/{event}', [EventPublicController::class, 'show'])->name('events.show');
Route::post('/events/{event}/register', [RegistrationController::class, 'store'])
    ->middleware('throttle:registration')
    ->name('events.register');
Route::post('/events/{event}/waitlist', [RegistrationController::class, 'storeWaitlist'])
    ->middleware('throttle:registration')
    ->name('events.waitlist');

// Ticket Lookup, Signed Email Link, Mobile QR Ticket & Attendee Cancellation
Route::get('/tickets/lookup', [TicketController::class, 'lookupForm'])->name('tickets.lookup.form');
Route::post('/tickets/lookup', [TicketController::class, 'lookup'])
    ->middleware('throttle:ticket-lookup')
    ->name('tickets.lookup');
Route::get('/tickets/view/{registration}', [TicketController::class, 'showSigned'])
    ->middleware('signed')
    ->name('tickets.signed');
Route::get('/tickets/{registration}', [TicketController::class, 'show'])->name('tickets.show');
Route::post('/tickets/{registration}/cancel', [TicketController::class, 'cancel'])->name('tickets.cancel');

// Staff Authentication
Route::get('/staff/login', [AuthController::class, 'showLogin'])->name('staff.login');
Route::post('/staff/login', [AuthController::class, 'login'])->name('staff.login.submit');

// Protected Staff Routes (All Staff: Organizer + Door Staff)
Route::prefix('staff')->name('staff.')->middleware('auth:staff')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboard (overview)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Door Check-in (Organizer & Door Staff)
    Route::get('/check-in', [CheckInController::class, 'index'])->name('checkin.index');
    Route::post('/check-in/scan', [CheckInController::class, 'scan'])
        ->middleware('throttle:staff-checkin')
        ->name('checkin.scan');

    // Attendee List & Search (Organizer & Door Staff)
    Route::get('/attendees', [AttendeeController::class, 'redirectToDefault'])->name('attendees.default');
    Route::get('/events/{event}/attendees', [AttendeeController::class, 'index'])->name('attendees.index');
    Route::post('/registrations/{registration}/undo-checkin', [AttendeeController::class, 'undoCheckIn'])->name('registrations.undo');

    // Organizer-Only Routes (Door Staff blocked with 403 Forbidden on server)
    Route::middleware('organizer')->group(function () {
        // Event Management CRUD
        Route::get('/events', [EventController::class, 'index'])->name('events.index');
        Route::get('/events/create', [EventController::class, 'create'])->name('events.create');
        Route::post('/events', [EventController::class, 'store'])->name('events.store');
        Route::get('/events/{event}/edit', [EventController::class, 'edit'])->name('events.edit');
        Route::put('/events/{event}', [EventController::class, 'update'])->name('events.update');
        Route::patch('/events/{event}/status', [EventController::class, 'updateStatus'])->name('events.status');

        // Waitlist Promotion, Staff Cancellation, CSV Export
        Route::get('/events/{event}/attendees/export', [AttendeeController::class, 'exportCsv'])->name('attendees.export');
        Route::post('/events/{event}/promote-waitlist', [AttendeeController::class, 'promoteWaitlist'])->name('attendees.promote');
        Route::post('/registrations/{registration}/cancel', [AttendeeController::class, 'cancel'])->name('registrations.cancel');

        // Staff Users Management & Audit Log
        Route::get('/users', [StaffUserController::class, 'index'])->name('users.index');
        Route::post('/users', [StaffUserController::class, 'store'])->name('users.store');
        Route::get('/audit-logs', [AuditLogController::class, 'index'])->name('audit-logs.index');
    });
});
