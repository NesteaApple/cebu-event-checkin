<?php

namespace App\Services;

use App\Models\Event;
use App\Models\Registration;

class TicketCodeService
{
    private const ALPHABET = '23456789ABCDEFGHJKLMNPQRSTUVWXYZ';

    public function generateForEvent(Event $event): string
    {
        $prefix = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', $event->code_prefix ?: 'EVT'));
        $prefix = substr($prefix !== '' ? $prefix : 'EVT', 0, 6);

        do {
            $random = $this->randomToken(8);
            $sig = $this->sign($event->id, $prefix, $random);
            $code = "{$prefix}-{$random}-{$sig}";
        } while (Registration::where('ticket_code', $code)->exists());

        return $code;
    }

    public function normalize(string $code): string
    {
        return strtoupper(trim($code));
    }

    public function verifySignature(int $eventId, string $code): bool
    {
        $normalized = $this->normalize($code);
        $parts = explode('-', $normalized);

        if (count($parts) !== 3) {
            return false;
        }

        [$prefix, $random, $sig] = $parts;

        if ($prefix === '' || strlen($random) !== 8 || strlen($sig) !== 6) {
            return false;
        }

        $expected = $this->sign($eventId, $prefix, $random);

        return hash_equals($expected, $sig);
    }

    private function sign(int $eventId, string $prefix, string $random): string
    {
        $key = (string) config('app.key', 'fallback-key');
        $payload = "{$eventId}:{$prefix}:{$random}";

        return strtoupper(substr(hash_hmac('sha256', $payload, $key), 0, 6));
    }

    private function randomToken(int $length): string
    {
        $chars = self::ALPHABET;
        $max = strlen($chars) - 1;
        $out = '';

        for ($i = 0; $i < $length; $i++) {
            $out .= $chars[random_int(0, $max)];
        }

        return $out;
    }
}
