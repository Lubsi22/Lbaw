<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\User;

class AdminEdit extends Mailable
{
    use Queueable, SerializesModels;

    
    public User $user;
    public array $changes;
    public function __construct(User $user, array $changes)
    {
        //
        $this->user = $user;
        $this->changes = $changes;
    }

   public function build(){
        return $this
            ->subject('Your account information was updated')
            ->view('mail.admin_edit_user');
   }
}
