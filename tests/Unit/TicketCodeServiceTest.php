<?php

namespace Tests\Unit;

use App\Services\TicketCodeService;
use Tests\TestCase;

class TicketCodeServiceTest extends TestCase
{
    public function test_verify_signature_rejects_sequential_and_tampered_codes(): void
    {
        $service = new TicketCodeService;

        $this->assertFalse($service->verifySignature(1, 'CDM-000001'));
        $this->assertFalse($service->verifySignature(1, 'CDM-00000001-ABCDEF'));
        $this->assertFalse($service->verifySignature(1, ''));
        $this->assertFalse($service->verifySignature(1, 'INVALID'));
    }

    public function test_normalize_trims_and_uppercases_ticket_codes(): void
    {
        $service = new TicketCodeService;

        $this->assertSame('CDM-7K3P9Q4M-9F2A8C', $service->normalize('  cdm-7k3p9q4m-9f2a8c  '));
    }
}
