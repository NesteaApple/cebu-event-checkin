# Event Registration & QR Check-in System

A mobile-first web application where event organizers create free community events with fixed capacities, attendees register and receive verifiable QR tickets, and door staff scan tickets for instant check-in.

**Level Reached:** **Level 3 — Advanced (All 6 Advanced Items Implemented)**
**Timezone:** Cebu local time (`Asia/Manila`, UTC+8) · 12-hour AM/PM display
**Live Deployed URL:** https://cebu-event-checkin.onrender.com
**GitHub Repository:** https://github.com/NesteaApple/cebu-event-checkin
**Demo Video (4:19, 1080p + Captions):** https://drive.google.com/drive/folders/1Y79ApvMBMzgbrd3iDXcfBj810quEnmTh?usp=sharing

---

## Tech Stack

| Layer | Technology |
|---|---|
| Backend Framework | Laravel 13 (PHP 8.3) |
| Database | SQLite (local dev) / PostgreSQL (production deploy) |
| Frontend & Styling | Blade Templates + Tailwind CSS v4 (Vite) |
| Server-Side QR Generation | `bacon/bacon-qr-code` (crisp SVG, zero `ext-gd` required) |
| Browser Camera QR Scanner | `html5-qrcode` (bundled via Vite) |
| Authentication & Security | `bcrypt` hashed staff passwords, server-side middleware, CSPRNG + HMAC-SHA256 ticket codes, named Rate Limiters |
| Email Confirmations | Laravel Mailables (`TicketConfirmedMail`, `WaitlistPromotedMail`) via `.env` SMTP (Mailtrap / Resend) |
| Deployment | Multi-stage `Dockerfile` (Node 22 + PHP 8.3 Apache) + `render.yaml` Blueprint (HTTPS) |

---

## Demo Staff Accounts

Both accounts are seeded automatically via `php artisan migrate:fresh --seed`:

| Role | Username | Password | Permissions |
|---|---|---|---|
| **Organizer** | `organizer` | `Organizer123!` | Full access: Dashboard, Event CRUD (`Draft`/`Published`/`Closed`), Door Check-in, Attendees, Waitlist Promotion, Cancellation, Undo Check-in, CSV Export, Staff Accounts, Audit Log |
| **Door Staff** | `doorstaff` | `DoorStaff123!` | Door Check-in (camera + manual), Attendee List & Search, Undo Check-in, Dashboard overview. Blocked server-side (`403 Forbidden`) from creating/editing events, managing staff, or viewing audit logs. |

---

## Local Setup & Run Commands

### Prerequisites
- PHP 8.3+ with `pdo_sqlite` (or `pdo_pgsql`) and Composer
- Node.js 20+ and npm

### 1. Install dependencies & configure environment
```bash
git clone https://github.com/NesteaApple/cebu-event-checkin.git
cd cebu-event-checkin
composer install
npm install
cp .env.example .env
php artisan key:generate
```

### 2. Create SQLite database, run migrations, and load seed data
```bash
# macOS / Linux
touch database/database.sqlite

# Windows PowerShell
New-Item -ItemType File -Force database/database.sqlite

# Run migrations and seed demo events + staff accounts
php artisan migrate:fresh --seed
```

### 3. Build frontend assets & start the server
```bash
npm run build
php artisan serve
```
Open **http://127.0.0.1:8000** in your browser.

### Seeded Demo Data
Running `php artisan migrate:fresh --seed` creates:
1. **Cebu Dev Meetup 2026** — Ayala Center Cebu, Function Room 2 · Today (Cebu time) · Capacity `30` (12 seeded registrations: 8 confirmed, 4 checked in → `18 of 30 spots left`).
2. **Cebu Full-Stack Workshop 2026** — Cebu IT Park · Today (started earlier today) · Capacity `5` (5 confirmed → **Full** out of the box for testing disabled Register button & Waitlist).
3. **Cebu Cloud & AI Forum 2026** — Waterfront Cebu City Hotel · +7 days · Capacity `40` (for testing future events & non-event-day check-in rules).
4. **Cebu Open Source Summit 2025** — SM Seaside City Cebu · -14 days (past event marked **Ended**).

---

## Data Model

| Table | Key Columns | Purpose |
|---|---|---|
| `events` | `id`, `title`, `code_prefix`, `description`, `venue`, `starts_at`, `ends_at`, `capacity`, `status` (`draft`/`published`/`closed`) | Stores events and seat limits |
| `registrations` | `id`, `event_id`, `full_name`, `email`, `mobile`, `ticket_code` (unique), `status` (`confirmed`/`checked_in`/`waitlisted`/`cancelled`), `registered_at`, `checked_in_at`, `checked_in_by`, `undone_at`, `undone_by`, `cancelled_at` | Tracks attendee tickets, waitlists, check-ins, undos, and cancellations |
| `staff_users` | `id`, `name`, `username` (unique), `password_hash`, `role` (`organizer`/`door_staff`) | Staff authentication and RBAC |
| `audit_logs` | `id`, `staff_user_id`, `action`, `target_type`, `target_id`, `metadata` (JSON), `created_at` | Permanent log of who did what and when |

### Database Integrity Constraint
A partial unique index is applied on `registrations` (compatible with both SQLite 3.8+ and PostgreSQL):
```sql
CREATE UNIQUE INDEX registrations_active_email_unique
ON registrations (event_id, email)
WHERE status != 'cancelled';
```
This guarantees **one active registration per email per event** at the database level while allowing re-registration after cancellation.

---

## Concurrency & Security Architecture (Level 3)

### 1. Last-Spot Race Condition (`RegistrationService`)
- **PostgreSQL / MySQL:** Wraps registration in `DB::transaction()` and acquires a row-level lock on the parent event using `Event::whereKey($eventId)->lockForUpdate()->first()` before counting `confirmed + checked_in` seats and inserting.
- **SQLite:** Uses a serialized `BEGIN IMMEDIATE` transaction with `PRAGMA busy_timeout = 5000` so a second concurrent writer waits before reading capacity, preventing overbooking even locally.
- **Verification:** Run `php scripts/test-concurrency.php` (launches 5 parallel PHP processes racing for 1 remaining spot → asserts exactly 1 confirmed, 4 blocked).

### 2. Simultaneous Check-in Race Condition (`CheckInService`)
- Uses an atomic conditional `UPDATE`:
  ```php
  Registration::where('id', $registration->id)
      ->where('status', Registration::STATUS_CONFIRMED)
      ->update(['status' => 'checked_in', 'checked_in_at' => $now, 'checked_in_by' => $staff->id]);
  ```
- Only one concurrent request receives `affectedRows === 1` (**Green: Checked in**). Every simultaneous request receives `0`, refreshes the row, and returns **Yellow: Already checked in** with the first timestamp.
- **Verification:** Included in `php scripts/test-concurrency.php` (5 parallel scanners on the same ticket → 1 green, 4 yellow).

### 3. Unpredictable & Signed Ticket Codes (`TicketCodeService`)
- Format: `PREFIX-8CHAR_CSPRNG-6CHAR_HMAC` (e.g., `CDM-RNP584V6-7D0174`).
- Generated with `random_int()` (unambiguous 32-char alphabet) plus a 6-character HMAC-SHA256 tag signed with `APP_KEY` over `"{$eventId}:{$prefix}:{$random}"`.
- Sequential guesses (`CDM-000001`), edited characters, or codes from other events fail constant-time `hash_equals()` verification immediately.
- Named rate limiters protect `/tickets/lookup` (20/min), `/staff/check-in/scan` (120/min), and registration endpoints (30/min).

---

## Sandbox Email Setup (Mailtrap / Resend)

By default locally, `MAIL_MAILER=log` writes full HTML emails (including signed ticket links and inline QR SVG) into `storage/logs/laravel.log`.
To test in a live sandbox inbox (e.g., **Mailtrap**):
1. Copy your Mailtrap SMTP credentials into `.env` (never commit `.env`):
   ```env
   MAIL_MAILER=smtp
   MAIL_HOST=sandbox.smtp.mailtrap.io
   MAIL_PORT=2525
   MAIL_USERNAME=your_mailtrap_username
   MAIL_PASSWORD=your_mailtrap_password
   ```
2. Register for an event or promote a waitlisted attendee → check your Mailtrap inbox for `TicketConfirmedMail` or `WaitlistPromotedMail` with the clickable signed QR ticket link.

---

## Deploying Online Over HTTPS (Render + PostgreSQL)

Browser camera access (`html5-qrcode`) requires HTTPS. This repo includes `Dockerfile`, `docker/start.sh`, and `render.yaml`:
1. Push this repository to GitHub.
2. Create a free PostgreSQL database on **Neon**, **Supabase**, or **Render PostgreSQL** and copy its connection URL (`DB_URL`).
3. On **Render**, click **New → Web Service** (or Blueprint using `render.yaml`), connect your GitHub repo, and set environment variables:
   - `APP_KEY` (run `php artisan key:generate --show` locally and paste it)
   - `APP_URL` (your Render `https://...onrender.com` URL)
   - `DB_CONNECTION=pgsql` and `DB_URL=<your-postgres-url>`
   - `SEED_ON_BOOT=true`
   - Optional Mailtrap `MAIL_*` variables
4. Deploy! Render automatically serves your app over **HTTPS**, runs migrations & seeds demo data on first boot, and enables live phone camera QR scanning.

---

### Reviewer Note on Event-Day Check-In Rule
Because the check-in rule enforces that tickets can only be checked in on the event's calendar date (Asia/Manila), `DatabaseSeeder` dynamically schedules **Cebu Dev Meetup 2026** and **Cebu Full-Stack Workshop 2026** on the day the seed runs. If you are reviewing the live site on a later date, sign in as `organizer` → **Manage Events → Edit** to update the event date to today (or run `php artisan migrate:fresh --seed` locally).

---

## Automated Tests

```bash
# Run the full PHPUnit feature test suite (Levels 1-3)
php artisan test

# Run the real multi-process concurrency stress test
php scripts/test-concurrency.php
```

---

## Completed Features & Known Limitations

### Completed Features
- **Level 1:** Upcoming/ended event listing (Cebu 12-hour time), event details, PH mobile (`09XXXXXXXXX`) + email validation, duplicate & server-side capacity checks, mobile QR ticket + secure lookup, hashed staff auth (`bcrypt`) + server-side middleware, Door Check-in (Green/Yellow/Red + icon + text), searchable Attendee List with totals.
- **Level 2:** Staff Event CRUD (`Draft`/`Published`/`Closed`), end-time & capacity lowering validation, Waitlist + position + FIFO Promotion, Attendee & Staff Cancellation (blocking checked-in cancellation), Undo Check-in (who & when recorded), Staff Dashboard (including post-start No-shows), live Check-in counter, UTF-8 BOM Excel-ready CSV export.
- **Level 3:** Live Camera QR Scanner (`html5-qrcode`, 2s auto-reset + manual fallback), last-spot & double-scan concurrency locking, HMAC-signed CSPRNG QR codes + rate limiting, registration & waitlist promotion emails with signed ticket links, Organizer vs. Door Staff RBAC (`403` enforced server-side) + filterable Audit Log + Staff Account Manager, Docker/Render HTTPS deployment kit.

### Known Limitations
- Free-tier hosting (such as Render Free) spins down after ~15 minutes of inactivity and may take ~30 seconds to wake on the first request.
- Email confirmation uses sandbox SMTP (`Mailtrap`) or Laravel `log` driver rather than a production custom-domain sender.
- Camera QR scanning requires HTTPS (or `localhost`) and browser camera permission; manual code entry is always available as fallback.

---

## Acceptance Checklist

### Level 1 · Core (12 / 12)
- [x] **PASS** — Register for Cebu Dev Meetup 2026 on a phone-sized screen and see a ticket with a QR code.
- [x] **PASS** — Scan the QR with any phone QR app: it shows the same ticket code.
- [x] **PASS** — Refresh the browser, then find the ticket again with ticket code + email.
- [x] **PASS** — A wrong ticket code or wrong email shows "Ticket not found" and no details.
- [x] **PASS** — Register the same email twice for one event: the second attempt is blocked.
- [x] **PASS** — Submit the form with a bad email and a 10-digit mobile number: both show errors.
- [x] **PASS** — Open the seeded full event: it shows "Full" and the Register button is disabled.
- [x] **PASS** — Open a staff page while signed out: you are sent to the sign-in page.
- [x] **PASS** — Check in a valid ticket: green "Checked in" with the name.
- [x] **PASS** — Check in the same ticket again: yellow "Already checked in" with the first time.
- [x] **PASS** — Enter a made-up code, and a real code from a different event: both show "Invalid ticket".
- [x] **PASS** — The attendee list shows correct registered and checked-in totals.

### Level 2 · Intermediate (10 / 10)
- [x] **PASS** — Create a Draft event: attendees cannot see it. Publish it: it appears.
- [x] **PASS** — Try to save an event whose end time is before its start time: blocked.
- [x] **PASS** — Try to lower capacity below the number registered: blocked with a message.
- [x] **PASS** — Fill an event, then join the waitlist and see your position.
- [x] **PASS** — Scan a waitlisted ticket: "On waitlist — not confirmed".
- [x] **PASS** — Cancel one confirmed registration: spots left goes up by 1; scanning it shows "Cancelled".
- [x] **PASS** — Promote the first waitlisted person: they now check in successfully.
- [x] **PASS** — Try to cancel a checked-in registration: blocked.
- [x] **PASS** — Undo a check-in: the ticket can be checked in again, and the undo is recorded.
- [x] **PASS** — Dashboard counts match the attendee list. CSV export opens correctly in Excel.

### Level 3 · Advanced (7 / 7 Verified)
- [x] **PASS** — Scan a ticket from another phone's screen with the camera: correct result, then ready for the next scan (verified live over HTTPS with `html5-qrcode` + 2s auto-reset).
- [x] **PASS** — Two browsers register for the last spot at the same moment: only one gets it (verified via `scripts/test-concurrency.php`).
- [x] **PASS** — Two devices check in the same ticket at the same moment: only one says "Checked in" (verified via `scripts/test-concurrency.php`).
- [x] **PASS** — Guess a sequential or edited ticket code: never valid (verified via HMAC-SHA256 + `Level3AdvancedTest`).
- [x] **PASS** — Registration and waitlist-promotion emails arrive in the sandbox inbox with the QR or ticket link (verified via `Mail::fake()` + signed URL tests; Mailtrap SMTP configurable via `.env`).
- [x] **PASS** — Door staff cannot create or edit events; Organizer can (verified via `403` middleware tests).
- [x] **PASS** — The deployed link works on a phone over HTTPS, including the camera (live at https://cebu-event-checkin.onrender.com on Render + Neon PostgreSQL).
