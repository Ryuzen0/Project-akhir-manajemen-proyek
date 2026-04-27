<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ContactMessageMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public array $messageData)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Pesan Baru Form Kontak: ' . ucfirst($this->messageData['topik']),
            replyTo: [
                new \Illuminate\Mail\Mailables\Address(
                    $this->messageData['email'],
                    $this->messageData['nama']
                ),
            ],
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.contact-message',
            with: [
                'data' => $this->messageData,
            ],
        );
    }
}
