<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\Registration;
use App\Models\StaffUser;
use App\Services\TicketCodeService;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $ticketCodes = app(TicketCodeService::class);
        $now = Carbon::now('Asia/Manila');

        // 1. Seed Staff Users (passwords hashed with bcrypt)
        $organizer = StaffUser::updateOrCreate(
            ['username' => 'organizer'],
            [
                'name' => 'Maria Santos (Organizer)',
                'password_hash' => Hash::make('Organizer123!'),
                'role' => StaffUser::ROLE_ORGANIZER,
            ]
        );

        StaffUser::updateOrCreate(
            ['username' => 'doorstaff'],
            [
                'name' => 'Carlo Reyes (Door Staff)',
                'password_hash' => Hash::make('DoorStaff123!'),
                'role' => StaffUser::ROLE_DOOR_STAFF,
            ]
        );

        // 2. Event 1 — Required Demo Event: Cebu Dev Meetup 2026 (Capacity 30, Today)
        $meetup = Event::create([
            'title' => 'Cebu Dev Meetup 2026',
            'code_prefix' => 'CDM',
            'description' => 'Join Cebu developers, students, and builders for lightning talks on modern web apps, open-source tooling, and community networking. Free admission with QR check-in at the door.',
            'venue' => 'Ayala Center Cebu, Function Room 2',
            'starts_at' => $now->copy()->setTime(18, 0, 0),
            'ends_at' => $now->copy()->setTime(23, 55, 0),
            'capacity' => 30,
            'status' => Event::STATUS_PUBLISHED,
        ]);

        $meetupAttendees = [
            ['Juan Dela Cruz', 'juan.delacruz@example.com', '09171234501', Registration::STATUS_CHECKED_IN],
            ['Ana Lim', 'ana.lim@example.com', '09181234502', Registration::STATUS_CHECKED_IN],
            ['Miguel Tan', 'miguel.tan@example.com', '09191234503', Registration::STATUS_CHECKED_IN],
            ['Sofia Garcia', 'sofia.garcia@example.com', '09201234504', Registration::STATUS_CHECKED_IN],
            ['Paolo Mendoza', 'paolo.mendoza@example.com', '09171234505', Registration::STATUS_CONFIRMED],
            ['Camille Villanueva', 'camille.v@example.com', '09181234506', Registration::STATUS_CONFIRMED],
            ['Rafael Aquino', 'rafael.aquino@example.com', '09191234507', Registration::STATUS_CONFIRMED],
            ['Bea Navarro', 'bea.navarro@example.com', '09211234508', Registration::STATUS_CONFIRMED],
            ['Jerome Bautista', 'jerome.b@example.com', '09171234509', Registration::STATUS_CONFIRMED],
            ['Katrina Ramos', 'katrina.ramos@example.com', '09181234510', Registration::STATUS_CONFIRMED],
            ['Nico Torres', 'nico.torres@example.com', '09191234511', Registration::STATUS_CONFIRMED],
            ['Trisha Flores', 'trisha.flores@example.com', '09201234512', Registration::STATUS_CONFIRMED],
        ];

        foreach ($meetupAttendees as $idx => [$name, $email, $mobile, $status]) {
            $registeredAt = $now->copy()->subHours(24 - $idx);
            $checkedIn = $status === Registration::STATUS_CHECKED_IN;

            Registration::create([
                'event_id' => $meetup->id,
                'full_name' => $name,
                'email' => $email,
                'mobile' => $mobile,
                'ticket_code' => $ticketCodes->generateForEvent($meetup),
                'status' => $status,
                'registered_at' => $registeredAt,
                'checked_in_at' => $checkedIn ? $now->copy()->subMinutes(45 - ($idx * 5)) : null,
                'checked_in_by' => $checkedIn ? $organizer->id : null,
            ]);
        }

        // 3. Event 2 — Required Seeded FULL Event (Capacity 5, Today)
        $fullWorkshop = Event::create([
            'title' => 'Cebu Full-Stack Workshop 2026',
            'code_prefix' => 'CFW',
            'description' => 'Hands-on small-group workshop on Laravel, REST APIs, and database design. Limited to 5 seats so every participant gets direct mentor feedback.',
            'venue' => 'Cebu IT Park, Skyrise 4B Training Room',
            'starts_at' => $now->copy()->setTime(9, 0, 0),
            'ends_at' => $now->copy()->setTime(23, 55, 0),
            'capacity' => 5,
            'status' => Event::STATUS_PUBLISHED,
        ]);

        $fullAttendees = [
            ['Mark Uy', 'mark.uy@example.com', '09175550001'],
            ['Liza Ong', 'liza.ong@example.com', '09175550002'],
            ['Kevin Go', 'kevin.go@example.com', '09175550003'],
            ['Denise Sy', 'denise.sy@example.com', '09175550004'],
            ['Christian Chua', 'christian.chua@example.com', '09175550005'],
        ];

        foreach ($fullAttendees as $idx => [$name, $email, $mobile]) {
            Registration::create([
                'event_id' => $fullWorkshop->id,
                'full_name' => $name,
                'email' => $email,
                'mobile' => $mobile,
                'ticket_code' => $ticketCodes->generateForEvent($fullWorkshop),
                'status' => Registration::STATUS_CONFIRMED,
                'registered_at' => $now->copy()->subDays(2)->addMinutes($idx * 10),
            ]);
        }

        // 4. Event 3 — Future Upcoming Event (+7 days)
        $futureEvent = Event::create([
            'title' => 'Cebu Cloud & AI Forum 2026',
            'code_prefix' => 'CCA',
            'description' => 'Afternoon forum exploring practical cloud deployment, security best practices, and AI developer workflows for local engineering teams.',
            'venue' => 'Waterfront Cebu City Hotel, Lahug',
            'starts_at' => $now->copy()->addDays(7)->setTime(13, 0, 0),
            'ends_at' => $now->copy()->addDays(7)->setTime(17, 0, 0),
            'capacity' => 40,
            'status' => Event::STATUS_PUBLISHED,
        ]);

        Registration::create([
            'event_id' => $futureEvent->id,
            'full_name' => 'Elena Mercado',
            'email' => 'elena.mercado@example.com',
            'mobile' => '09178880001',
            'ticket_code' => $ticketCodes->generateForEvent($futureEvent),
            'status' => Registration::STATUS_CONFIRMED,
            'registered_at' => $now->copy()->subHours(6),
        ]);

        // 5. Event 4 — Past / Ended Event (-14 days)
        Event::create([
            'title' => 'Cebu Open Source Summit 2025',
            'code_prefix' => 'COS',
            'description' => 'Annual gathering celebrating open-source maintainers and student contributors across Visayas.',
            'venue' => 'SM Seaside City Cebu, Sky Hall',
            'starts_at' => $now->copy()->subDays(14)->setTime(9, 0, 0),
            'ends_at' => $now->copy()->subDays(14)->setTime(17, 0, 0),
            'capacity' => 50,
            'status' => Event::STATUS_PUBLISHED,
        ]);
    }
}
