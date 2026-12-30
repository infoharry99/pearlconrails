<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ContactAdminNotification extends Mailable
{
    use Queueable, SerializesModels;

    public array $enquiryData;
    public ?int $enquiryId;

    public function __construct(array $enquiryData, ?int $enquiryId = null)
    {
        $this->enquiryData = $enquiryData;
        $this->enquiryId = $enquiryId;
    }

    public function envelope(): Envelope
    {
        $topic = !empty($this->enquiryData['subject'])
            ? $this->enquiryData['subject']
            : ($this->enquiryData['companyName'] ?? 'Website Enquiry');

        return new Envelope(
            subject: 'New Contact Enquiry: ' . $topic . ' — ' . ($this->enquiryData['fullName'] ?? ''),
            replyTo: [
                new Address(
                    $this->enquiryData['emailAddress'],
                    $this->enquiryData['fullName'] ?? ''
                ),
            ],
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.contact-admin',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
