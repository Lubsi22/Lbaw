<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class EmployerApplicationStatus extends Mailable
{
    use Queueable, SerializesModels;
    public $jobOffer;
    public $status;
    public function __construct($jobOffer, $status)
    {
        $this->jobOffer = $jobOffer;
        $this->status = $status;
    }
    public function build(){
        return 
            $this
                ->subject('Your Application was accepted')
                ->view('mail.status')
                ->with([
                    'jofOffer' => $this->jobOffer,
                    'status' => $this->status
                ]);

    }
}
