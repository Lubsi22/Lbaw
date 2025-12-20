<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AdminMail extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Create a new message instance.
     */
    public $admin;
    public $plainPassword;
    public function __construct($admin, $plainPassword)
    {
        //
        $this->admin = $admin;
        $this->plainPassword = $plainPassword;
    }

    public function build(){
        return $this
            ->subject('Your Admin Account Has Been Created')
            ->view('mail.admin_created');
    }
}
