<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class MatchingJob extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public $jobOffer;
    public $jobSeeker;
    
    public function __construct($jobOffer, $jobSeeker)
    {
        $this->jobOffer = $jobOffer;
        $this->jobSeeker = $jobSeeker;
    }

    public function build(){
        return $this
            ->subject('New job opportunity that matches your profile')
            ->view('mail.matching-job');
    }
}
