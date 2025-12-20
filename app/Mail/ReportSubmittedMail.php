<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Address;

class ReportSubmittedMail extends Mailable
{
    public $reportedUser;
    public $article;
    public $reportSummary;
    public $reporterName;
    public $targetType;

    public function __construct($reportedUser, $article, $reportSummary, $reporterName, $targetType) {
        $this->reportedUser = $reportedUser;
        $this->article = $article;
        $this->reportSummary = $reportSummary;
        $this->reporterName = $reporterName;
        $this->targetType = $targetType;
    }

    public function envelope() {
        $subject = $this->targetType === 'article' 
            ? 'Your Article Has Been Reported - News Hive'
            : 'Your Profile Has Been Reported - News Hive';

        return new Envelope(
            from: new Address(env('MAIL_FROM_ADDRESS'), env('MAIL_FROM_NAME')),
            subject: $subject,
        );
    }
    
    public function content() {
        return new Content(
            view: 'emails.report-submitted',
        );
    }
}
