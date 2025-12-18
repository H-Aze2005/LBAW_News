<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Address;

class PasswordResetMail extends Mailable
{
    public $user;
    public $temporaryPassword;

    public function __construct($user, $temporaryPassword) {
        $this->user = $user;
        $this->temporaryPassword = $temporaryPassword;
    }

    public function envelope() {
        return new Envelope(
            from: new Address(env('MAIL_FROM_ADDRESS'), env('MAIL_FROM_NAME')),
            subject: 'Password Reset - News Hive',
        );
    }
    
    public function content() {
        return new Content(
            view: 'emails.password-reset',
        );
    }
}
