<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AdminCustomMail extends Mailable
{
    use Queueable, SerializesModels;

    public User $user;
    public string $customSubject;
    public string $customMessage;

    public function __construct(User $user, string $subject, string $message)
    {
        $this->user          = $user;
        $this->customSubject = $subject;
        $this->customMessage = $message;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: $this->customSubject,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.admin-custom',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
