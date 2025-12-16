<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Address;

class AccountBlockedMail extends Mailable
{
    public $user;
    public $reason;

    public function __construct($user, $reason = null) {
        $this->user = $user;
        $this->reason = $reason;
    }

    public function envelope() {
        return new Envelope(
            from: new Address(env('MAIL_FROM_ADDRESS'), env('MAIL_FROM_NAME')),
            subject: 'Account Status Update - News Hive',
        );
    }
    
    public function content() {
        return new Content(
            view: 'emails.account-blocked',
        );
    }
}
