<?php

namespace App\Mail;

use App\Models\ContactMessage;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ContactNotification extends Mailable
{
    use SerializesModels;

    public function __construct(public ContactMessage $contact) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '📬 New Message: ' . ($this->contact->subject ?: 'Portfolio Inquiry') . ' — from ' . $this->contact->name,
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.contact-notification');
    }
}
