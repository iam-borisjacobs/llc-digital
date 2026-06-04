<?php

namespace App\Mail;

use App\Models\Payment;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PaymentSubmittedMail extends Mailable
{
    use Queueable, SerializesModels;

    public User $user;
    public Payment $payment;

    public function __construct(User $user, Payment $payment)
    {
        $this->user    = $user;
        $this->payment = $payment;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '⏳ Payment Received — Awaiting Verification',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.payment-submitted',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
