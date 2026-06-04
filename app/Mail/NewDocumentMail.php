<?php

namespace App\Mail;

use App\Models\Document;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class NewDocumentMail extends Mailable
{
    use Queueable, SerializesModels;

    public User $user;
    public Document $document;

    public function __construct(User $user, Document $document)
    {
        $this->user     = $user;
        $this->document = $document;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '📄 New Document Available — ' . $this->document->title,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.new-document',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
