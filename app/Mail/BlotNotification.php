<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class BlotNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $logSummary;

    public function __construct($logSummary)
    {
        $this->logSummary = $logSummary;
    }

    public function build()
    {
        return $this->subject('📢 BLOT AI Deployment Summary')
                    ->view('emails.blot')
                    ->with(['logSummary' => $this->logSummary]);
    }
}
