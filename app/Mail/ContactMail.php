<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\Contact;

class ContactMail extends Mailable
{
    use Queueable, SerializesModels;

    public Contact $contact;

    public function __construct(Contact $contact) //defines contuctor method
    {
        $this->contact = $contact;
    }

    public function envelope(): Envelope  //handles email metadata like subject and sender
    {
        return new Envelope(
            subject: 'New Contact Message',
        );
    }

    public function content(): Content //specifies which blade views to use
    {
        return new Content(
            view: 'emails.contact',
        );
    }

    public function attachments(): array //Defines any file attachments for the email
    {
        return [];
    }
}