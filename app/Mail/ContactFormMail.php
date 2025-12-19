<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Address;

class ContactFormMail extends Mailable
{
    public $name;
    public $email;
    public $subject;
    public $messageContent;

    public function __construct($name, $email, $subject, $messageContent) {
        $this->name = $name;
        $this->email = $email;
        $this->subject = $subject;
        $this->messageContent = $messageContent;
    }

    public function envelope() {
        // Validate email before creating Address
        $replyToAddresses = [];
        if (filter_var($this->email, FILTER_VALIDATE_EMAIL)) {
            $replyToAddresses[] = new Address($this->email, $this->name);
        }

        return new Envelope(
            from: new Address(env('MAIL_FROM_ADDRESS'), env('MAIL_FROM_NAME')),
            replyTo: $replyToAddresses,
            subject: 'Contact Form Submission - ' . $this->subject,
        );
    }
    
    public function content() {
        return new Content(
            view: 'emails.contact-form',
        );
    }
}
