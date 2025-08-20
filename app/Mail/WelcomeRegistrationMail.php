<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class WelcomeRegistrationMail extends Mailable
{
    use Queueable, SerializesModels;
    
    public $emailData;

    public function __construct($emailData)
    {
        $this->emailData = $emailData;
    }   

    public function build()
    {
        return $this->view('email.mails.welcomeRegistrationMail')
                    ->with(['emailData' => $this->emailData]); // Fixed variable usage
    }
}