<?php

namespace Tests\Feature;

use App\Mail\TicketConfirmedMail;
use App\Mail\WaitlistPromotedMail;
use App\Models\AuditLog;
use App\Models\Event;
use App\Models\Registration;
use App\Models\StaffUser;
use Carbon\Carbon;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class Level3AdvancedTest extends TestCase
{
    use RefreshDatabase;

    private StaffUser $organizer;

    private StaffUser $doorStaff;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        $this->organizer = StaffUser::where('username', 'organizer')->firstOrFail();
        $this->doorStaff = StaffUser::where('username', 'doorstaff')->firstOrFail();
    }

    public function test_sequential_or_tampered_ticket_codes_are_rejected_by_hmac_verification(): void
    {
        $meetup = Event::where('title', 'Cebu Dev Meetup 2026')->firstOrFail();
        $real = Registration::where('event_id', $meetup->id)
            ->where('status', Registration::STATUS_CONFIRMED)
            ->firstOrFail();

        // Flip last character of a real ticket code
        $lastChar = substr($real->ticket_code, -1);
        $tamperedChar = $lastChar === 'A' ? 'B' : 'A';
        $tamperedCode = substr($real->ticket_code, 0, -1).$tamperedChar;

        foreach (['CDM-000001', 'CDM-00000001-000000', $tamperedCode] as $badCode) {
            $this->actingAs($this->doorStaff, 'staff')
                ->postJson(route('staff.checkin.scan'), [
                    'event_id' => $meetup->id,
                    'ticket_code' => $badCode,
                ])
                ->assertOk()
                ->assertJson([
                    'outcome' => 'invalid',
                    'color' => 'red',
                    'headline' => 'Invalid ticket',
                ]);
        }

        // Real ticket still un-checked-in
        $this->assertEquals(Registration::STATUS_CONFIRMED, $real->fresh()->status);
    }

    public function test_ticket_lookup_endpoint_is_rate_limited(): void
    {
        // Limit is 20/min per IP
        for ($i = 0; $i < 20; $i++) {
            $this->post(route('tickets.lookup'), [
                'ticket_code' => 'CDM-FAKE'.$i,
                'contact' => 'nobody@example.com',
            ])->assertRedirect();
        }

        $this->post(route('tickets.lookup'), [
            'ticket_code' => 'CDM-FAKE99',
            'contact' => 'nobody@example.com',
        ])->assertStatus(429);
    }

    public function test_registration_and_waitlist_promotion_send_emails_with_working_signed_ticket_links(): void
    {
        Mail::fake();

        $meetup = Event::where('title', 'Cebu Dev Meetup 2026')->firstOrFail();

        // 1. Confirmed registration sends TicketConfirmedMail
        $this->post(route('events.register', $meetup), [
            'full_name' => 'Email Tester',
            'email' => 'email.tester@example.com',
            'mobile' => '09174445555',
        ])->assertRedirect();

        $reg = Registration::where('email', 'email.tester@example.com')->firstOrFail();

        Mail::assertSent(TicketConfirmedMail::class, function (TicketConfirmedMail $mail) use ($reg) {
            return $mail->hasTo('email.tester@example.com')
                && $mail->registration->id === $reg->id
                && str_contains($mail->qrSvg, '<svg');
        });

        // Signed link from email works in a fresh session without re-entering lookup form
        $this->flushSession();
        $signedUrl = URL::signedRoute('tickets.signed', ['registration' => $reg->id]);
        $this->get($signedUrl)->assertRedirect(route('tickets.show', $reg));
        $this->get(route('tickets.show', $reg))
            ->assertStatus(200)
            ->assertSee($reg->ticket_code);

        // Tampered signed URL returns 403
        $this->get($signedUrl.'tampered')->assertStatus(403);

        // 2. Waitlist promotion sends WaitlistPromotedMail
        $fullEvent = Event::where('title', 'Cebu Full-Stack Workshop 2026')->firstOrFail();
        $this->post(route('events.waitlist', $fullEvent), [
            'full_name' => 'Waitlist Emailer',
            'email' => 'wl.email@example.com',
            'mobile' => '09176667777',
        ])->assertRedirect();

        // Waitlisted does NOT send TicketConfirmedMail
        Mail::assertNotSent(TicketConfirmedMail::class, fn ($mail) => $mail->hasTo('wl.email@example.com'));

        // Free 1 spot and promote
        $confirmed = Registration::where('event_id', $fullEvent->id)
            ->where('status', Registration::STATUS_CONFIRMED)
            ->firstOrFail();

        $this->actingAs($this->organizer, 'staff')
            ->post(route('staff.registrations.cancel', $confirmed))
            ->assertRedirect();

        $this->actingAs($this->organizer, 'staff')
            ->post(route('staff.attendees.promote', $fullEvent))
            ->assertRedirect();

        Mail::assertSent(WaitlistPromotedMail::class, function (WaitlistPromotedMail $mail) {
            return $mail->hasTo('wl.email@example.com')
                && str_contains($mail->qrSvg, '<svg');
        });
    }

    public function test_door_staff_cannot_create_or_edit_events_but_organizer_can(): void
    {
        $meetup = Event::where('title', 'Cebu Dev Meetup 2026')->firstOrFail();
        $today = Carbon::now('Asia/Manila')->format('Y-m-d');

        // Door staff blocked with 403 on Organizer-only pages/actions
        $this->actingAs($this->doorStaff, 'staff')
            ->get(route('staff.events.index'))->assertStatus(403);
        $this->actingAs($this->doorStaff, 'staff')
            ->get(route('staff.events.create'))->assertStatus(403);
        $this->actingAs($this->doorStaff, 'staff')
            ->post(route('staff.events.store'), [
                'title' => 'Unauthorized Event',
                'description' => 'Door staff must never create events.',
                'venue' => 'Cebu',
                'event_date' => $today,
                'start_time' => '18:00',
                'end_time' => '21:00',
                'capacity' => 10,
                'status' => Event::STATUS_PUBLISHED,
            ])->assertStatus(403);
        $this->actingAs($this->doorStaff, 'staff')
            ->get(route('staff.events.edit', $meetup))->assertStatus(403);
        $this->actingAs($this->doorStaff, 'staff')
            ->get(route('staff.audit-logs.index'))->assertStatus(403);
        $this->actingAs($this->doorStaff, 'staff')
            ->get(route('staff.users.index'))->assertStatus(403);

        // Door staff CAN access check-in & attendee list
        $this->actingAs($this->doorStaff, 'staff')
            ->get(route('staff.checkin.index'))
            ->assertStatus(200)
            ->assertSee('Camera QR Scanner');

        $this->actingAs($this->doorStaff, 'staff')
            ->get(route('staff.attendees.index', $meetup))
            ->assertStatus(200);

        // Organizer CAN access event management, staff management, and audit logs
        $this->actingAs($this->organizer, 'staff')
            ->get(route('staff.events.index'))->assertStatus(200);
        $this->actingAs($this->organizer, 'staff')
            ->get(route('staff.audit-logs.index'))->assertStatus(200);
        $this->actingAs($this->organizer, 'staff')
            ->get(route('staff.users.index'))->assertStatus(200);
    }

    public function test_audit_log_records_key_staff_actions(): void
    {
        $meetup = Event::where('title', 'Cebu Dev Meetup 2026')->firstOrFail();
        $ticket = Registration::where('event_id', $meetup->id)
            ->where('status', Registration::STATUS_CONFIRMED)
            ->firstOrFail();

        $this->actingAs($this->doorStaff, 'staff')
            ->postJson(route('staff.checkin.scan'), [
                'event_id' => $meetup->id,
                'ticket_code' => $ticket->ticket_code,
            ])->assertOk();

        $this->actingAs($this->organizer, 'staff')
            ->post(route('staff.registrations.undo', $ticket))
            ->assertRedirect();

        $this->assertTrue(AuditLog::where('action', 'checkin.recorded')->where('staff_user_id', $this->doorStaff->id)->exists());
        $this->assertTrue(AuditLog::where('action', 'checkin.undone')->where('staff_user_id', $this->organizer->id)->exists());

        $this->actingAs($this->organizer, 'staff')
            ->get(route('staff.audit-logs.index'))
            ->assertStatus(200)
            ->assertSee('Check-in Recorded')
            ->assertSee('Check-in Undone');
    }
}
