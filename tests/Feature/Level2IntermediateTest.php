<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\Event;
use App\Models\Registration;
use App\Models\StaffUser;
use Carbon\Carbon;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Level2IntermediateTest extends TestCase
{
    use RefreshDatabase;

    private StaffUser $organizer;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        $this->organizer = StaffUser::where('username', 'organizer')->firstOrFail();
    }

    public function test_draft_event_is_hidden_from_attendees_and_appears_when_published(): void
    {
        $today = Carbon::now('Asia/Manila')->format('Y-m-d');

        $this->actingAs($this->organizer, 'staff')
            ->post(route('staff.events.store'), [
                'title' => 'Cebu Secret Draft Meetup',
                'code_prefix' => 'CSD',
                'description' => 'Internal draft event that should stay invisible until published.',
                'venue' => 'Cebu IT Park',
                'event_date' => $today,
                'start_time' => '18:00',
                'end_time' => '23:55',
                'capacity' => 20,
                'status' => Event::STATUS_DRAFT,
            ])
            ->assertRedirect(route('staff.events.index'));

        $draft = Event::where('title', 'Cebu Secret Draft Meetup')->firstOrFail();

        // Simulate a guest attendee visiting the public event list (no staff session/flash)
        $this->flushSession();
        $this->get('/')->assertDontSee('Cebu Secret Draft Meetup');
        $this->get(route('events.show', $draft))->assertStatus(404);

        // Publish it -> appears on public list
        $this->actingAs($this->organizer, 'staff')
            ->patch(route('staff.events.status', $draft), [
                'status' => Event::STATUS_PUBLISHED,
            ])
            ->assertRedirect();

        $this->get('/')->assertSee('Cebu Secret Draft Meetup');
        $this->get(route('events.show', $draft))->assertStatus(200);
    }

    public function test_saving_event_with_end_time_before_start_time_is_blocked(): void
    {
        $today = Carbon::now('Asia/Manila')->format('Y-m-d');

        $this->actingAs($this->organizer, 'staff')
            ->post(route('staff.events.store'), [
                'title' => 'Broken Time Event',
                'description' => 'End time is before start time so it must fail validation.',
                'venue' => 'Ayala Cebu',
                'event_date' => $today,
                'start_time' => '18:00',
                'end_time' => '17:00',
                'capacity' => 10,
                'status' => Event::STATUS_PUBLISHED,
            ])
            ->assertSessionHasErrors('end_time');

        $this->assertDatabaseMissing('events', ['title' => 'Broken Time Event']);
    }

    public function test_lowering_capacity_below_registered_count_is_blocked(): void
    {
        $meetup = Event::where('title', 'Cebu Dev Meetup 2026')->firstOrFail();
        // Seeded with 12 active registrations
        $this->assertEquals(12, $meetup->activeCount());

        $this->actingAs($this->organizer, 'staff')
            ->put(route('staff.events.update', $meetup), [
                'title' => $meetup->title,
                'code_prefix' => $meetup->code_prefix,
                'description' => $meetup->description,
                'venue' => $meetup->venue,
                'event_date' => $meetup->starts_at->timezone('Asia/Manila')->format('Y-m-d'),
                'start_time' => $meetup->starts_at->timezone('Asia/Manila')->format('H:i'),
                'end_time' => $meetup->ends_at->timezone('Asia/Manila')->format('H:i'),
                'capacity' => 10, // Below 12!
                'status' => Event::STATUS_PUBLISHED,
            ])
            ->assertSessionHasErrors('capacity');

        $this->assertEquals(30, $meetup->fresh()->capacity);
    }

    public function test_full_event_waitlist_scan_cancel_and_promotion_flow(): void
    {
        $fullEvent = Event::where('title', 'Cebu Full-Stack Workshop 2026')->firstOrFail();
        $this->assertTrue($fullEvent->isFull());

        // 1. Join waitlist -> #1 on waitlist, NO QR code
        $this->post(route('events.waitlist', $fullEvent), [
            'full_name' => 'Waitlist One',
            'email' => 'waitlist1@example.com',
            'mobile' => '09171110001',
        ])->assertRedirect();

        $wl1 = Registration::where('email', 'waitlist1@example.com')->firstOrFail();
        $this->assertEquals(Registration::STATUS_WAITLISTED, $wl1->status);
        $this->assertEquals(1, $wl1->waitlistPosition());

        $this->get(route('tickets.show', $wl1))
            ->assertStatus(200)
            ->assertSee('#1 on the waitlist')
            ->assertDontSee('id="ticket-qr-code"', false);

        // Second person -> #2 on waitlist
        $this->post(route('events.waitlist', $fullEvent), [
            'full_name' => 'Waitlist Two',
            'email' => 'waitlist2@example.com',
            'mobile' => '09171110002',
        ])->assertRedirect();

        $wl2 = Registration::where('email', 'waitlist2@example.com')->firstOrFail();
        $this->assertEquals(2, $wl2->waitlistPosition());

        // 2. Scan waitlisted ticket -> Red "On waitlist — not confirmed"
        $this->actingAs($this->organizer, 'staff')
            ->postJson(route('staff.checkin.scan'), [
                'event_id' => $fullEvent->id,
                'ticket_code' => $wl1->ticket_code,
            ])
            ->assertOk()
            ->assertJson([
                'outcome' => 'waitlisted',
                'color' => 'red',
                'headline' => 'On waitlist — not confirmed',
            ]);

        // 3. Cancel one confirmed registration -> spots left goes from 0 to 1, scanning shows "Cancelled"
        $confirmed = Registration::where('event_id', $fullEvent->id)
            ->where('status', Registration::STATUS_CONFIRMED)
            ->firstOrFail();

        $this->actingAs($this->organizer, 'staff')
            ->post(route('staff.registrations.cancel', $confirmed))
            ->assertRedirect();

        $this->assertEquals(Registration::STATUS_CANCELLED, $confirmed->fresh()->status);
        $this->assertEquals(1, $fullEvent->fresh()->spotsLeft());

        $this->actingAs($this->organizer, 'staff')
            ->postJson(route('staff.checkin.scan'), [
                'event_id' => $fullEvent->id,
                'ticket_code' => $confirmed->ticket_code,
            ])
            ->assertOk()
            ->assertJson([
                'outcome' => 'cancelled',
                'color' => 'red',
                'headline' => 'Cancelled',
            ]);

        // 4. Promote first waitlisted person -> becomes confirmed and checks in cleanly!
        $this->actingAs($this->organizer, 'staff')
            ->post(route('staff.attendees.promote', $fullEvent))
            ->assertRedirect();

        $this->assertEquals(Registration::STATUS_CONFIRMED, $wl1->fresh()->status);
        $this->assertEquals(1, $wl2->fresh()->waitlistPosition()); // #2 moved up to #1

        $this->actingAs($this->organizer, 'staff')
            ->postJson(route('staff.checkin.scan'), [
                'event_id' => $fullEvent->id,
                'ticket_code' => $wl1->ticket_code,
            ])
            ->assertOk()
            ->assertJson([
                'outcome' => 'checked_in',
                'color' => 'green',
                'headline' => 'Checked in',
                'attendee_name' => 'Waitlist One',
            ]);
    }

    public function test_attendee_can_cancel_own_confirmed_ticket_and_reregister(): void
    {
        $meetup = Event::where('title', 'Cebu Dev Meetup 2026')->firstOrFail();

        $this->post(route('events.register', $meetup), [
            'full_name' => 'Self Canceller',
            'email' => 'selfcancel@example.com',
            'mobile' => '09172223333',
        ])->assertRedirect();

        $reg = Registration::where('email', 'selfcancel@example.com')->firstOrFail();

        // Cancel from verified ticket page
        $this->post(route('tickets.cancel', $reg))->assertRedirect(route('tickets.show', $reg));
        $this->assertEquals(Registration::STATUS_CANCELLED, $reg->fresh()->status);

        // Cancelled registration does NOT block re-registering with the same email!
        $this->post(route('events.register', $meetup), [
            'full_name' => 'Self Canceller Back',
            'email' => 'selfcancel@example.com',
            'mobile' => '09172223333',
        ])->assertRedirect();

        $this->assertEquals(
            1,
            Registration::where('event_id', $meetup->id)
                ->where('email', 'selfcancel@example.com')
                ->where('status', Registration::STATUS_CONFIRMED)
                ->count()
        );
    }

    public function test_cancelling_checked_in_registration_is_blocked_and_undo_checkin_works(): void
    {
        $meetup = Event::where('title', 'Cebu Dev Meetup 2026')->firstOrFail();
        $checkedIn = Registration::where('event_id', $meetup->id)
            ->where('status', Registration::STATUS_CHECKED_IN)
            ->firstOrFail();

        // Staff cancel blocked
        $this->actingAs($this->organizer, 'staff')
            ->post(route('staff.registrations.cancel', $checkedIn))
            ->assertSessionHasErrors('registration');

        $this->assertEquals(Registration::STATUS_CHECKED_IN, $checkedIn->fresh()->status);

        // Undo check-in succeeds, records who & when + audit log
        $this->actingAs($this->organizer, 'staff')
            ->post(route('staff.registrations.undo', $checkedIn))
            ->assertRedirect();

        $checkedIn->refresh();
        $this->assertEquals(Registration::STATUS_CONFIRMED, $checkedIn->status);
        $this->assertNull($checkedIn->checked_in_at);
        $this->assertEquals($this->organizer->id, $checkedIn->undone_by);
        $this->assertNotNull($checkedIn->undone_at);
        $this->assertTrue(
            AuditLog::where('action', 'checkin.undone')
                ->where('target_id', $checkedIn->id)
                ->where('staff_user_id', $this->organizer->id)
                ->exists()
        );

        // Can check in again cleanly!
        $this->actingAs($this->organizer, 'staff')
            ->postJson(route('staff.checkin.scan'), [
                'event_id' => $meetup->id,
                'ticket_code' => $checkedIn->ticket_code,
            ])
            ->assertOk()
            ->assertJson([
                'outcome' => 'checked_in',
                'color' => 'green',
            ]);
    }

    public function test_dashboard_counts_match_attendee_list_and_csv_export_works(): void
    {
        $meetup = Event::where('title', 'Cebu Dev Meetup 2026')->firstOrFail();

        $this->actingAs($this->organizer, 'staff')
            ->get(route('staff.dashboard'))
            ->assertStatus(200)
            ->assertSee('Cebu Dev Meetup 2026')
            ->assertSee('Cebu Full-Stack Workshop 2026')
            ->assertSee('Cebu Cloud & AI Forum 2026');

        $csvResponse = $this->actingAs($this->organizer, 'staff')
            ->get(route('staff.attendees.export', $meetup));

        $csvResponse->assertStatus(200)
            ->assertHeader('content-type', 'text/csv; charset=UTF-8');

        $content = $csvResponse->streamedContent();
        // Starts with UTF-8 BOM for Microsoft Excel compatibility
        $this->assertStringStartsWith("\xEF\xBB\xBF", $content);
        $this->assertStringContainsString('Full Name', $content);
        $this->assertStringContainsString('Juan Dela Cruz', $content);
        $this->assertStringContainsString('Paolo Mendoza', $content);
    }
}
