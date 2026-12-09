<?php

namespace App\Mail;

use App\Models\ContactMessage;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ContactReceived extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public ContactMessage $msg)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Website enquiry: ' . ($this->msg->subject ?: 'New message'),
            replyTo: [new Address($this->msg->email, $this->msg->name)],
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.contact');
    }
}
