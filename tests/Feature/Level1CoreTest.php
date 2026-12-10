<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\Registration;
use App\Models\StaffUser;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class Level1CoreTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_event_list_shows_upcoming_events_spots_left_and_marks_past_events_ended(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200)
            ->assertSee('Cebu Dev Meetup 2026')
            ->assertSee('18 of 30 spots left')
            ->assertSee('Cebu Full-Stack Workshop 2026')
            ->assertSee('Full')
            ->assertSee('Cebu Open Source Summit 2025')
            ->assertSee('Ended');
    }

    public function test_seeded_full_event_shows_full_and_disables_register_button_and_blocks_server_post(): void
    {
        $fullEvent = Event::where('title', 'Cebu Full-Stack Workshop 2026')->firstOrFail();

        $this->get(route('events.show', $fullEvent))
            ->assertStatus(200)
            ->assertSee('Full')
            ->assertSee('disabled', false);

        // Server-side enforcement even if user bypasses disabled UI button
        $this->post(route('events.register', $fullEvent), [
            'full_name' => 'Bypass Tester',
            'email' => 'bypass@example.com',
            'mobile' => '09171234567',
        ])->assertSessionHasErrors('event');

        $this->assertDatabaseMissing('registrations', [
            'event_id' => $fullEvent->id,
            'email' => 'bypass@example.com',
        ]);
    }

    public function test_registration_validates_bad_email_and_10_digit_mobile_number(): void
    {
        $meetup = Event::where('title', 'Cebu Dev Meetup 2026')->firstOrFail();

        $response = $this->post(route('events.register', $meetup), [
            'full_name' => 'Test Attendee',
            'email' => 'not-an-email',
            'mobile' => '0917123456', // 10 digits (invalid)
        ]);

        $response->assertSessionHasErrors(['email', 'mobile']);

        // Also reject 11 digits not starting with 09
        $this->post(route('events.register', $meetup), [
            'full_name' => 'Test Attendee',
            'email' => 'valid@example.com',
            'mobile' => '08171234567',
        ])->assertSessionHasErrors(['mobile']);
    }

    public function test_attendee_can_register_receive_qr_ticket_and_lookup_ticket_again(): void
    {
        $meetup = Event::where('title', 'Cebu Dev Meetup 2026')->firstOrFail();

        $response = $this->post(route('events.register', $meetup), [
            'full_name' => 'Maria Clara',
            'email' => 'Maria.Clara@Example.com',
            'mobile' => '09179998888',
        ]);

        $registration = Registration::where('email', 'maria.clara@example.com')->firstOrFail();
        $response->assertRedirect(route('tickets.show', $registration));

        // Ticket page shows QR SVG, ticket code, event info, attendee name
        $this->get(route('tickets.show', $registration))
            ->assertStatus(200)
            ->assertSee('Cebu Dev Meetup 2026')
            ->assertSee('Maria Clara')
            ->assertSee($registration->ticket_code)
            ->assertSee('<svg', false);

        // Simulate fresh session (new browser / refresh after clearing session) -> cannot open URL directly without lookup
        $this->flushSession();
        $this->get(route('tickets.show', $registration))
            ->assertRedirect(route('tickets.lookup.form'));

        // Find ticket again with ticket_code + email
        $this->post(route('tickets.lookup'), [
            'ticket_code' => $registration->ticket_code,
            'contact' => 'maria.clara@example.com',
        ])->assertRedirect(route('tickets.show', $registration));

        $this->get(route('tickets.show', $registration))
            ->assertStatus(200)
            ->assertSee($registration->ticket_code);

        // Also works with mobile number
        $this->flushSession();
        $this->post(route('tickets.lookup'), [
            'ticket_code' => $registration->ticket_code,
            'contact' => '09179998888',
        ])->assertRedirect(route('tickets.show', $registration));
    }

    public function test_wrong_ticket_code_or_wrong_email_shows_ticket_not_found_and_leaks_nothing(): void
    {
        $registration = Registration::firstOrFail();

        // Wrong email with real code
        $response = $this->followingRedirects()->post(route('tickets.lookup'), [
            'ticket_code' => $registration->ticket_code,
            'contact' => 'wrong@example.com',
        ]);

        $response->assertSee('Ticket not found')
            ->assertDontSee($registration->full_name)
            ->assertDontSee($registration->email);

        // Wrong code with real email
        $response2 = $this->followingRedirects()->post(route('tickets.lookup'), [
            'ticket_code' => 'CDM-000001',
            'contact' => $registration->email,
        ]);

        $response2->assertSee('Ticket not found')
            ->assertDontSee($registration->full_name);
    }

    public function test_same_email_cannot_register_twice_for_same_event(): void
    {
        $meetup = Event::where('title', 'Cebu Dev Meetup 2026')->firstOrFail();

        $this->post(route('events.register', $meetup), [
            'full_name' => 'Duplicate Person',
            'email' => 'dup@example.com',
            'mobile' => '09171112222',
        ])->assertRedirect();

        // Second attempt with different casing is blocked
        $this->post(route('events.register', $meetup), [
            'full_name' => 'Duplicate Person Again',
            'email' => 'DUP@Example.com',
            'mobile' => '09173334444',
        ])->assertSessionHasErrors('email');

        $this->assertEquals(1, Registration::where('event_id', $meetup->id)->where('email', 'dup@example.com')->count());
    }

    public function test_staff_pages_require_sign_in_and_passwords_are_hashed(): void
    {
        $meetup = Event::where('title', 'Cebu Dev Meetup 2026')->firstOrFail();

        $this->get(route('staff.checkin.index'))->assertRedirect(route('staff.login'));
        $this->get(route('staff.attendees.index', $meetup))->assertRedirect(route('staff.login'));
        $this->post(route('staff.checkin.scan'), [
            'event_id' => $meetup->id,
            'ticket_code' => 'CDM-FAKE',
        ])->assertRedirect(route('staff.login'));

        $staff = StaffUser::where('username', 'organizer')->firstOrFail();
        $this->assertNotEquals('Organizer123!', $staff->password_hash);
        $this->assertTrue(Hash::check('Organizer123!', $staff->password_hash));
    }

    public function test_staff_checkin_handles_valid_duplicate_invalid_and_wrong_event_tickets(): void
    {
        $staff = StaffUser::where('username', 'organizer')->firstOrFail();
        $meetup = Event::where('title', 'Cebu Dev Meetup 2026')->firstOrFail();
        $workshop = Event::where('title', 'Cebu Full-Stack Workshop 2026')->firstOrFail();

        $validTicket = Registration::where('event_id', $meetup->id)
            ->where('status', Registration::STATUS_CONFIRMED)
            ->firstOrFail();

        $otherEventTicket = Registration::where('event_id', $workshop->id)->firstOrFail();

        // 1. Valid ticket -> Green Checked in with name
        $this->actingAs($staff, 'staff')
            ->postJson(route('staff.checkin.scan'), [
                'event_id' => $meetup->id,
                'ticket_code' => $validTicket->ticket_code,
            ])
            ->assertOk()
            ->assertJson([
                'outcome' => 'checked_in',
                'color' => 'green',
                'headline' => 'Checked in',
                'attendee_name' => $validTicket->full_name,
            ]);

        // 2. Same ticket again -> Yellow Already checked in with first time
        $this->actingAs($staff, 'staff')
            ->postJson(route('staff.checkin.scan'), [
                'event_id' => $meetup->id,
                'ticket_code' => $validTicket->ticket_code,
            ])
            ->assertOk()
            ->assertJson([
                'outcome' => 'already_checked_in',
                'color' => 'yellow',
                'headline' => 'Already checked in',
                'attendee_name' => $validTicket->full_name,
            ]);

        // 3. Made-up / sequential code -> Red Invalid ticket
        $this->actingAs($staff, 'staff')
            ->postJson(route('staff.checkin.scan'), [
                'event_id' => $meetup->id,
                'ticket_code' => 'CDM-000001',
            ])
            ->assertOk()
            ->assertJson([
                'outcome' => 'invalid',
                'color' => 'red',
                'headline' => 'Invalid ticket',
            ]);

        // 4. Real code from a different event -> Red Invalid ticket
        $this->actingAs($staff, 'staff')
            ->postJson(route('staff.checkin.scan'), [
                'event_id' => $meetup->id,
                'ticket_code' => $otherEventTicket->ticket_code,
            ])
            ->assertOk()
            ->assertJson([
                'outcome' => 'invalid',
                'color' => 'red',
                'headline' => 'Invalid ticket',
            ]);
    }

    public function test_staff_attendee_list_shows_accurate_totals_and_supports_search(): void
    {
        $staff = StaffUser::where('username', 'organizer')->firstOrFail();
        $meetup = Event::where('title', 'Cebu Dev Meetup 2026')->firstOrFail();
        $target = Registration::where('event_id', $meetup->id)->where('full_name', 'Paolo Mendoza')->firstOrFail();

        $this->actingAs($staff, 'staff')
            ->get(route('staff.attendees.index', $meetup))
            ->assertStatus(200)
            ->assertSee('Registered / Capacity')
            ->assertSee('12')
            ->assertSee('/ 30')
            ->assertSee('Checked In / Registered')
            ->assertSee('Paolo Mendoza');

        // Search by name
        $this->actingAs($staff, 'staff')
            ->get(route('staff.attendees.index', ['event' => $meetup, 'q' => 'Paolo']))
            ->assertStatus(200)
            ->assertSee('Paolo Mendoza')
            ->assertDontSee('Juan Dela Cruz');

        // Search by ticket code
        $this->actingAs($staff, 'staff')
            ->get(route('staff.attendees.index', ['event' => $meetup, 'q' => $target->ticket_code]))
            ->assertStatus(200)
            ->assertSee('Paolo Mendoza');
    }
}
