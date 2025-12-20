<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class JobSeekerApply extends Mailable
{
    use Queueable, SerializesModels;
    public $jobOffer;
    public $jobSeeker;

    public function __construct($jobOffer, $jobSeeker)
    {
        $this->jobOffer = $jobOffer;
        $this->jobSeeker = $jobSeeker;
    }

    public function build()
    {
        return $this
            ->subject('New application received')
            ->view('mail.employer-new-application');
    }
    
}
