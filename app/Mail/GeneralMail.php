<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class GeneralMail extends Mailable
{
    use Queueable, SerializesModels;

    public $subjectText;
    public $messageContent;
    public $buttonText;
    public $buttonUrl;
    public $customerName;

    /**
     * Create a new message instance.
     *
     * This mail is used by admin to send:
     * - Seasonal greetings (Christmas, New Year)
     * - Promotions
     * - Announcements
     * - Customer appreciation messages
     */
    public function __construct(
        $subjectText,
        $messageContent,
        $buttonText = null,
        $buttonUrl = null,
        $customerName = null
    ) {
        $this->subjectText = $subjectText;
        $this->messageContent = $messageContent;
        $this->buttonText = $buttonText;
        $this->buttonUrl = $buttonUrl;
        $this->customerName = $customerName;
    }

    /**
     * Email subject
     */
    public function envelope()
    {
        return new Envelope(
            subject: $this->subjectText,
        );
    }

    /**
     * Email view
     */
    public function content()
    {
        return new Content(
            view: 'emails.general',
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