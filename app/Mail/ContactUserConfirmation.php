<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ContactUserConfirmation extends Mailable
{
    use Queueable, SerializesModels;

    public array $enquiryData;

    public function __construct(array $enquiryData)
    {
        $this->enquiryData = $enquiryData;
    }

    public function envelope(): Envelope
    {
        $adminEmail = config('mail.admin_address', 'sales@pearlcon.com');

        return new Envelope(
            subject: 'Thank you for contacting Pearlcon Rail Services',
            replyTo: [
                new Address($adminEmail, 'Pearlcon Rail Services'),
            ],
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.contact-user',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
