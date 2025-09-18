<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ContactFormMail extends Mailable
{
    use Queueable, SerializesModels;

    public $data; // para sa client form data

    /**
     * Create a new message instance.
     */
    public function __construct($data)
    {
        $this->data = $data; // store form data
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->data['subject'] ?? 'Contact Form Mail',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.contact', // ang Blade view natin para sa HTML email
            with: [
                'data' => $this->data, // ipadala ang client info sa view
                'pseudoFrom' => $this->data['name'] . ' <' . $this->data['email'] . '>', // pseudo sender
            ]
        );
    }

    /**
     * Get the attachments for the message.
     */
    public function attachments(): array
    {
        return [];
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this->from('your_email@gmail.com', 'Your Website')
                    ->replyTo($this->data['email'], $this->data['name']); // reply sa client
    }
}
