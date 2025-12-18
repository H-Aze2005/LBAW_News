<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Address;

class AdminPromotionMail extends Mailable
{
    public $user;

    public function __construct($user) {
        $this->user = $user;
    }

    public function envelope() {
        return new Envelope(
            from: new Address(env('MAIL_FROM_ADDRESS'), env('MAIL_FROM_NAME')),
            subject: 'Congratulations! You\'re Now an Administrator - News Hive',
        );
    }
    
    public function content() {
        return new Content(
            view: 'emails.admin-promotion',
        );
    }
}
