<?php

namespace App\Mail;

use App\Models\Contact;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Queue\SerializesModels;

class ContactFormMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public function __construct(
        public Contact $contact
    ) {}

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            from: new Address('custserv@futurestarr.com', 'FutureStarr Support'),
            replyTo: [
                new Address($this->contact->email, $this->contact->name),
            ],
            subject: 'New Contact Message from ' . $this->contact->name,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        // Make sure you have a view file at:
        // resources/views/emails/contact.blade.php
        return new Content(
            view: 'emails.contact',
            with: [
                'visitor' => $this->contact,
            ],
        );
    }
}