<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AppointmentConfirmedMail extends Mailable
{
    use Queueable, SerializesModels;

    public $appointment;

    /**
     * Create a new message instance.
     */
    public function __construct($appointment)
    {
        $this->appointment = $appointment;
    }

    /**
     * Email subject
     */
    public function envelope()
    {
        return new Envelope(
            subject: 'Your Appointment Has Been Confirmed',
        );
    }

    /**
     * Email view
     */
    public function content()
    {
        return new Content(
            view: 'emails.appointment-confirmed',
        );
    }

    /**
     * Attachments
     */
    public function attachments()
    {
        return [];
    }
}