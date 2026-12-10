<?php

namespace App\Mail;

use App\Models\Registration;
use App\Services\QrCodeService;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\URL;

class WaitlistPromotedMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $ticketUrl;

    public string $qrSvg;

    public function __construct(
        public Registration $registration,
    ) {
        $this->registration->loadMissing('event');
        $this->ticketUrl = URL::signedRoute('tickets.signed', ['registration' => $this->registration->id]);
        $this->qrSvg = app(QrCodeService::class)->toSvg($this->registration->ticket_code, 200);
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Seat Confirmed! You were promoted from the waitlist: ' . $this->registration->event->title,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.waitlist-promoted',
        );
    }
}
