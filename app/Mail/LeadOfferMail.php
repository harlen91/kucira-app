<?php

namespace App\Mail;

use App\Models\Lead;
use App\Models\Plan;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class LeadOfferMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Lead $lead,
        public string $offerSubject,
        public string $offerMessage,
        public ?Plan $plan = null,
        public bool $includeTrialCta = true
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->offerSubject,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.lead-offer',
        );
    }
}
