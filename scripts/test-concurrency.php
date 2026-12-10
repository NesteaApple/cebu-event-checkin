<?php

/**
 * Real multi-process concurrency verification script (Level 3 #13).
 *
 * Tests BOTH:
 * 1. Last-spot race condition: 5 parallel PHP processes try to register for an event with 1 spot left.
 *    Expected: exactly 1 Confirmed, 4 rejected ("already full"), 0 overbooking.
 * 2. Simultaneous double check-in: 5 parallel PHP processes try to check in the exact same ticket.
 *    Expected: exactly 1 "checked_in" (green), 4 "already_checked_in" (yellow).
 *
 * Usage:
 *   php scripts/test-concurrency.php
 */

declare(strict_types=1);

$root = dirname(__DIR__);
require $root.'/vendor/autoload.php';

$app = require $root.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Event;
use App\Models\Registration;
use App\Models\StaffUser;
use App\Services\CheckInService;
use App\Services\RegistrationService;
use Carbon\Carbon;
use Illuminate\Validation\ValidationException;

// Worker mode: invoked as child process
if (($argv[1] ?? null) === '--worker-register') {
    $event = Event::findOrFail((int) $argv[2]);
    $idx = (int) $argv[3];
    $service = app(RegistrationService::class);
    try {
        $reg = $service->register($event, [
            'full_name' => "Race User {$idx}",
            'email' => "race.user.{$idx}.{$event->id}@example.com",
            'mobile' => '0917000000'.$idx,
        ], false);
        echo json_encode(['status' => 'confirmed', 'ticket_code' => $reg->ticket_code]);
    } catch (ValidationException $e) {
        echo json_encode(['status' => 'blocked', 'message' => implode(' ', $e->validator->errors()->all())]);
    }
    exit(0);
}

if (($argv[1] ?? null) === '--worker-checkin') {
    $event = Event::findOrFail((int) $argv[2]);
    $code = (string) $argv[3];
    $staff = StaffUser::firstOrFail();
    $service = app(CheckInService::class);
    $res = $service->checkIn($event, $code, $staff);
    echo json_encode(['outcome' => $res['outcome'], 'color' => $res['color']]);
    exit(0);
}

// Coordinator mode
$now = Carbon::now('Asia/Manila');
$raceEvent = Event::create([
    'title' => 'Concurrency Race Test Event',
    'code_prefix' => 'RCE',
    'description' => 'Temporary event created by concurrency stress test.',
    'venue' => 'Cebu Test Lab',
    'starts_at' => $now->copy()->setTime(9, 0),
    'ends_at' => $now->copy()->setTime(23, 55),
    'capacity' => 1,
    'status' => Event::STATUS_PUBLISHED,
]);

$php = PHP_BINARY;
$script = __FILE__;

echo "=== Test 1: 5 parallel processes racing for the LAST 1 SPOT ===\n";
$procs = [];
$pipesList = [];
for ($i = 1; $i <= 5; $i++) {
    $cmd = [$php, $script, '--worker-register', (string) $raceEvent->id, (string) $i];
    $procs[$i] = proc_open($cmd, [1 => ['pipe', 'w'], 2 => ['pipe', 'w']], $pipes);
    $pipesList[$i] = $pipes;
}

$confirmed = 0;
$blocked = 0;
$winnerCode = null;

foreach ($procs as $i => $proc) {
    $out = stream_get_contents($pipesList[$i][1]);
    $err = stream_get_contents($pipesList[$i][2]);
    fclose($pipesList[$i][1]);
    fclose($pipesList[$i][2]);
    proc_close($proc);
    $data = json_decode(trim($out), true);
    echo "  Worker {$i}: ".trim($out).($err ? " [ERR: ".trim($err)."]" : '')."\n";
    if (($data['status'] ?? null) === 'confirmed') {
        $confirmed++;
        $winnerCode = $data['ticket_code'];
    } elseif (($data['status'] ?? null) === 'blocked') {
        $blocked++;
    }
}

echo "Result: confirmed={$confirmed}, blocked={$blocked} (expected confirmed=1, blocked=4)\n";
$pass1 = ($confirmed === 1 && $blocked === 4 && $raceEvent->activeCount() === 1);
echo $pass1 ? "PASS: Last-spot race condition prevented!\n\n" : "FAIL: Overbooking occurred!\n\n";

echo "=== Test 2: 5 parallel processes scanning the SAME TICKET simultaneously ===\n";
$procs = [];
$pipesList = [];
for ($i = 1; $i <= 5; $i++) {
    $cmd = [$php, $script, '--worker-checkin', (string) $raceEvent->id, (string) $winnerCode];
    $procs[$i] = proc_open($cmd, [1 => ['pipe', 'w'], 2 => ['pipe', 'w']], $pipes);
    $pipesList[$i] = $pipes;
}

$checkedIn = 0;
$already = 0;

foreach ($procs as $i => $proc) {
    $out = stream_get_contents($pipesList[$i][1]);
    $err = stream_get_contents($pipesList[$i][2]);
    fclose($pipesList[$i][1]);
    fclose($pipesList[$i][2]);
    proc_close($proc);
    $data = json_decode(trim($out), true);
    echo "  Scanner {$i}: ".trim($out).($err ? " [ERR: ".trim($err)."]" : '')."\n";
    if (($data['outcome'] ?? null) === 'checked_in') {
        $checkedIn++;
    } elseif (($data['outcome'] ?? null) === 'already_checked_in') {
        $already++;
    }
}

// Cleanup temporary test event
$raceEvent->delete();

echo "Result: checked_in={$checkedIn}, already_checked_in={$already} (expected checked_in=1, already_checked_in=4)\n";
$pass2 = ($checkedIn === 1 && $already === 4);
echo $pass2 ? "PASS: Simultaneous check-in race condition prevented!\n" : "FAIL: Double check-in occurred!\n";

exit(($pass1 && $pass2) ? 0 : 1);
