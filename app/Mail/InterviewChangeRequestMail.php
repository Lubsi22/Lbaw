<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class InterviewChangeRequestMail extends Mailable
{
    use Queueable, SerializesModels;

    public $application;
    public $changeRequest;

    public function __construct($application, $changeRequest)
    {
        $this->application = $application;
        $this->changeRequest = $changeRequest;
    }

    public function build()
    {
        return $this
            ->subject('Interview Change Request')
            ->view('mail.interview_change_request')
            ->with([
                'application' => $this->application,
                'changeRequest' => $this->changeRequest,
            ]);
    }
}
